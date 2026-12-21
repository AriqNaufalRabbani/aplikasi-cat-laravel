<?php

namespace Tests\Feature;

use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\Module;
use App\Models\Question;
use App\Models\User;
use Tests\TestCase;

class CatApplicationTest extends TestCase
{
    public function test_login_page_renders(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Portal Aplikasi CAT');
    }

    public function test_peserta_dashboard_and_full_exam_flow(): void
    {
        $peserta = User::whereRaw("LOWER(role) = 'peserta'")->where('aktif', 'Y')->firstOrFail();
        $module = Module::where('aktif', 'Y')
            ->whereHas('questions', fn ($q) => $q->where('aktif', 'Y'))
            ->firstOrFail();

        $createdAttemptId = null;

        try {
            // Dashboard, History, Certificates
            $this->actingAs($peserta)->get('/dashboard')->assertStatus(200)->assertSee($module->module);
            $this->actingAs($peserta)->get('/exam/history')->assertStatus(200);
            $this->actingAs($peserta)->get('/certificates')->assertStatus(200);

            // Start Exam
            $this->actingAs($peserta)->get('/exam/' . $module->id)
                ->assertStatus(200)
                ->assertSee($module->module);

            $attempt = ExamAttempt::where('user_id', $peserta->id)
                ->where('module_id', $module->id)
                ->whereNull('finished_at')
                ->latest('crtdt')
                ->firstOrFail();
            $createdAttemptId = $attempt->id;

            // Answer every active question with its correct key_answer
            $questions = Question::where('id_module', $module->id)->where('aktif', 'Y')->get();
            foreach ($questions as $q) {
                $this->actingAs($peserta)
                    ->postJson('/exam/' . $attempt->id . '/save', [
                        'question_id' => $q->id,
                        'answer_id' => $q->key_answer,
                    ])
                    ->assertStatus(200)
                    ->assertJson(['status' => 'saved']);
            }

            // Submit Exam
            $this->actingAs($peserta)
                ->postJson('/exam/' . $attempt->id . '/submit')
                ->assertStatus(200)
                ->assertJson(['status' => 'submitted']);

            $attempt->refresh();
            $this->assertNotNull($attempt->finished_at);
            $this->assertEquals(100, $attempt->score);

            // Result & Certificate pages
            $this->actingAs($peserta)->get('/exam/result/' . $attempt->id)->assertStatus(200)->assertSee('LULUS');
            $this->actingAs($peserta)->get('/certificates/' . $attempt->id)->assertStatus(200)->assertSee('SERTIFIKAT KELULUSAN');

            // Peserta cannot access admin routes
            $this->actingAs($peserta)->get('/admin/modules')->assertRedirect('/dashboard');
        } finally {
            if ($createdAttemptId) {
                ExamAnswer::where('attempt_id', $createdAttemptId)->delete();
                ExamAttempt::where('id', $createdAttemptId)->delete();
            }
        }
    }

    public function test_admin_routes_render_successfully(): void
    {
        $admin = User::whereRaw("LOWER(role) = 'admin'")->where('aktif', 'Y')->firstOrFail();
        $module = Module::firstOrFail();

        $this->actingAs($admin)->get('/dashboard')->assertStatus(200)->assertSee('Dashboard Administrator');
        $this->actingAs($admin)->get('/admin/modules')->assertStatus(200)->assertSee($module->module);
        $this->actingAs($admin)->get('/admin/modules/' . $module->id . '/questions')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/categories')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/users')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/results')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/results/export')->assertStatus(200);
    }
}
