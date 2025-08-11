<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateTestUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:generate-test {--reset : Delete existing test users before generating new ones}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate test users for each department with default password: password123';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('開始生成測試使用者...');

        // Reset option: delete existing test users
        if ($this->option('reset')) {
            $this->info('刪除現有測試使用者...');
            User::where('email', 'like', 'test.%@example.com')->delete();
            $this->info('現有測試使用者已刪除。');
        }

        // Get user role (not admin)
        $userRole = Role::where('name', 'user')->first();
        if (!$userRole) {
            $this->error('找不到 user 角色，請先建立角色系統');
            return 1;
        }

        // Get all departments
        $departments = Department::orderBy('name')->get();
        
        if ($departments->isEmpty()) {
            $this->error('找不到任何部門，請先建立部門');
            return 1;
        }

        $this->info("找到 {$departments->count()} 個部門");

        $createdUsers = [];

        foreach ($departments as $department) {
            // Generate test user for each department
            $username = $this->generateUsername($department->name);
            $email = "test.{$username}@example.com";
            
            // Check if user already exists
            $existingUser = User::where('email', $email)->first();
            if ($existingUser) {
                $this->warn("使用者 {$email} 已存在，跳過");
                continue;
            }

            // Create test user
            $user = User::create([
                'name' => "測試使用者 - {$department->name}",
                'email' => $email,
                'password' => bcrypt('password123'),
                'department_id' => $department->id,
            ]);

            // Assign user role
            $user->roles()->attach($userRole->id);

            $createdUsers[] = [
                'name' => $user->name,
                'email' => $user->email,
                'department' => $department->name,
                'password' => 'password123'
            ];

            $this->line("✓ 建立使用者: {$user->name} ({$user->email})");
        }

        $this->newLine();
        $this->info("成功建立 " . count($createdUsers) . " 個測試使用者");
        
        if (!empty($createdUsers)) {
            $this->newLine();
            $this->info('測試使用者帳號資訊:');
            $this->table(
                ['姓名', 'Email', '部門', '密碼'],
                array_map(function ($user) {
                    return [
                        $user['name'],
                        $user['email'],
                        $user['department'],
                        $user['password']
                    ];
                }, $createdUsers)
            );
        }

        return 0;
    }

    /**
     * Generate a username from department name
     */
    private function generateUsername(string $departmentName): string
    {
        // Convert traditional Chinese characters to simpler representations first
        $replacements = [
            '東區' => 'east',
            '南區' => 'south',
            '西區' => 'west',
            '北區' => 'north',
            '中西區' => 'west',
            '中區' => 'center',
            '安平區' => 'anping',
            '安南區' => 'annan',
            '永康區' => 'yongkang',
            '歸仁區' => 'guiren',
            '新化區' => 'xinhua',
            '左鎮區' => 'zuozhen',
            '玉井區' => 'yujing',
            '楠西區' => 'nanxi',
            '南化區' => 'nanhua',
            '仁德區' => 'rende',
            '關廟區' => 'guanmiao',
            '龍崎區' => 'longqi',
            '官田區' => 'guantian',
            '麻豆區' => 'madou',
            '佳里區' => 'jiali',
            '西港區' => 'xigang',
            '七股區' => 'qigu',
            '將軍區' => 'jiangjun',
            '學甲區' => 'xuejia',
            '北門區' => 'beimen',
            '新營區' => 'xinying',
            '後壁區' => 'houbi',
            '白河區' => 'baihe',
            '東山區' => 'dongshan',
            '六甲區' => 'liujia',
            '下營區' => 'xiaying',
            '柳營區' => 'liuying',
            '鹽水區' => 'yanshui',
            '善化區' => 'shanhua',
            '大內區' => 'danei',
            '山上區' => 'shanshang',
            '新市區' => 'xinshi',
            '安定區' => 'anding',
            // Special departments
            '人事室' => 'hr',
            '會計室' => 'accounting',
            '政風室' => 'ethics',
            '秘書室' => 'secretary',
            '企劃科' => 'planning',
            '保健科' => 'health',
            '醫事科' => 'medical',
            '食品藥物管理科' => 'food-drug',
            '心理健康科' => 'mental-health',
            '長期照護科' => 'long-care',
            '綜合企劃科' => 'general-planning',
            '疾病管制科' => 'disease-control',
            '環境及職業衛生科' => 'environment',
            '衛生稽查科' => 'inspection',
            '國民健康科' => 'public-health',
        ];

        foreach ($replacements as $chinese => $english) {
            if (str_contains($departmentName, $chinese)) {
                return $english;
            }
        }

        // Remove common suffixes and try again
        $cleaned = str_replace(['衛生所', '衛生局', '辦公室', '組', '科', '處'], '', $departmentName);
        
        // Try again with cleaned name
        foreach ($replacements as $chinese => $english) {
            if (str_contains($cleaned, $chinese)) {
                return $english;
            }
        }

        // Fallback: create a simple slug from the cleaned name
        $slug = Str::slug($cleaned, '');
        return $slug ?: 'dept' . crc32($departmentName); // Use hash if slug is empty
    }
}
