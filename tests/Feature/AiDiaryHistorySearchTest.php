<?php

namespace Tests\Feature;

use App\Http\Requests\Mcp\Tools\AiDiaryRequest;
use App\Repositories\Api\AiDiaryRepository;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class AiDiaryHistorySearchTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    private function createHistoryTable(): void
    {
        config([
            'database.connections.history_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => false,
            ],
        ]);
        DB::purge('history_test');
        config(['database.default' => 'history_test']);

        Schema::create('ai_agent_job_histories', function (Blueprint $table): void {
            $table->bigIncrements('idx');
            $table->string('target_table');
            $table->json('target_identifier');
            $table->unsignedBigInteger('request_user_idx');
            $table->dateTime('create_datetime')->nullable();
        });
    }

    protected function tearDown(): void
    {
        if (in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            Schema::dropIfExists('ai_agent_job_histories');
            DB::purge('history_test');
        }

        parent::tearDown();
    }

    public function test_history_request_accepts_all_domain_and_specific_target_filters_but_rejects_idx_alone(): void
    {
        $rules = (new AiDiaryRequest())->rules();

        $this->assertTrue(Validator::make([], $rules)->passes());
        $this->assertTrue(Validator::make(['target_table' => 'th_ai_diaries'], $rules)->passes());
        $this->assertTrue(Validator::make([
            'target_table' => 'th_ai_diaries',
            'target_idx' => 7,
        ], $rules)->passes());
        $this->assertTrue(Validator::make(['target_table' => 'dog_dictionaries'], $rules)->passes());
        $this->assertTrue(Validator::make([
            'target_table' => 'dog_dictionaries',
            'target_idx' => 7,
        ], $rules)->passes());
        $this->assertFalse(Validator::make(['target_idx' => 7], $rules)->passes());
    }

    public function test_history_search_filters_by_user_domain_and_target_and_keeps_deleted_source_history(): void
    {
        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('SQLite PDO 드라이버가 없어 Repository 통합 검증을 실행할 수 없습니다.');
        }

        $this->createHistoryTable();
        $this->insertHistory('th_ai_diaries', ['idx' => 7], 11);
        $this->insertHistory('th_ai_diary_details', ['idx' => 7], 11);
        $this->insertHistory('dog_dictionaries', [7, 8], 11);
        $this->insertHistory('th_ai_diaries', ['idx' => 9], 12);

        $repository = new AiDiaryRepository();

        $this->assertCount(3, $repository->paginateHistories([], 11)->items());
        $this->assertCount(1, $repository->paginateHistories([
            'target_table' => 'th_ai_diaries',
        ], 11)->items());
        $this->assertCount(1, $repository->paginateHistories([
            'target_table' => 'th_ai_diaries',
            'target_idx' => 7,
        ], 11)->items());
        $this->assertCount(1, $repository->paginateHistories([
            'target_table' => 'dog_dictionaries',
            'target_idx' => 7,
        ], 11)->items());
        $this->assertCount(0, $repository->paginateHistories([], 99)->items());
    }

    private function insertHistory(string $table, array $identifier, int $userIdx): void
    {
        DB::table('ai_agent_job_histories')->insert([
            'target_table' => $table,
            'target_identifier' => json_encode($identifier),
            'request_user_idx' => $userIdx,
            'create_datetime' => now(),
        ]);
    }
}
