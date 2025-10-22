<?php

namespace Secretwebmaster\WncmsContactForms\Database\Seeders;

use Illuminate\Database\Seeder;
use Secretwebmaster\WncmsContactForms\Models\ContactForm;
use Secretwebmaster\WncmsContactForms\Models\ContactFormOption;

class ContactFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create form options
        $options = [
            [
                'name'          => 'name',
                'type'          => 'text',
                'display_name'  => '姓名',
                'placeholder'   => '輸入你的名字',
                'is_required'   => false,
            ],
            [
                'name'          => 'email',
                'type'          => 'text',
                'display_name'  => 'Email',
                'placeholder'   => '輸入你的 Email',
                'is_required'   => false,
            ],
            [
                'name'          => 'message',
                'type'          => 'textarea',
                'display_name'  => '訊息',
                'placeholder'   => '輸入你要查詢的內容',
                'is_required'   => true,
            ],
            [
                'name'          => 'type',
                'type'          => 'select',
                'display_name'  => '查詢類型',
                'options'       => "售前查詢\r\n商務合作\r\n技術支援\r\n帳務查詢",
                'is_required'   => false,
            ],
        ];

        // Create each option
        foreach ($options as $data) {
            ContactFormOption::create([
                'name'          => $data['name'],
                'type'          => $data['type'],
                'display_name'  => $data['display_name'],
                'placeholder'   => $data['placeholder'] ?? null,
                'default_value' => $data['default_value'] ?? null,
                'options'       => $data['options'] ?? null,
            ]);
        }

        // Create contact form
        $form = ContactForm::create([
            'name'           => '頁腳聯絡我們',
            'title'          => '聯絡我們',
            'description'    => '如果您有任何問題，請透過此表單與我們聯絡。',
            'remark'         => '此表單位於網站頁腳',
            'success_action' => '<script>console.log("感謝您的訊息，我們會盡快回覆您！");</script>',
            'fail_action'    => '<script>console.log("發生錯誤，請稍後再試。");</script>',
        ]);

        // Attach specific options with pivot data (order + is_required)
        $attachList = [
            ['name' => 'name',    'order' => 1, 'is_required' => false],
            ['name' => 'email',   'order' => 2, 'is_required' => false],
            ['name' => 'message', 'order' => 3, 'is_required' => true],
            // ['name' => 'type',    'order' => 4, 'is_required' => false],
        ];

        foreach ($attachList as $item) {
            $option = ContactFormOption::where('name', $item['name'])->first();
            if ($option) {
                $form->options()->attach($option->id, [
                    'order'       => $item['order'],
                    'is_required' => $item['is_required'],
                ]);
            }
        }
    }
}
