<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddThemeColorToWeddingSettings extends Migration
{
    public function up()
    {
        $fields = [
            'theme_color' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'default'    => 'stone',
                'null'       => true,
                'after'      => 'music_url',
            ],
        ];

        $this->forge->addColumn('wedding_settings', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('wedding_settings', 'theme_color');
    }
}
