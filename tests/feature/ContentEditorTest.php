<?php

namespace Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Theme\Models\ThemeModel;
use User\Models\RoleModel;
use User\Models\UserModel;

class ContentEditorTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        $this->resetServices();
        $db = \Config\Database::connect();
        $db->table('roles')->truncate();
        $db->table('users')->where('1=1')->delete();
        $db->table('themes')->where('1=1')->delete();
        $roleModel = new RoleModel();
        $roleModel->insert(['name' => 'admin', 'permissions' => '["*"]']);
        (new UserModel())->insert([
            'username' => 'editoradmin',
            'email' => 'editor@kayacms.local',
            'password_hash' => password_hash('test123', PASSWORD_DEFAULT),
            'role_id' => (int) $roleModel->getInsertID(),
            'status' => 'active',
        ]);
        (new ThemeModel())->insert(['name' => 'Default', 'slug' => 'default', 'is_active' => 1]);
    }

    public function testContentFormHasUsableEditorWithoutThirdPartyBundle(): void
    {
        $this->post('/admin/auth/attempt', ['email' => 'editor@kayacms.local', 'password' => 'test123']);
        $this->session = $_SESSION;
        $result = $this->get('/admin/content/create');
        $result->assertOK();
        $this->assertStringContainsString('<textarea name="body" id="body-input"', $result->getBody());
        $this->assertStringNotContainsString('ckeditor/ckeditor.js', $result->getBody());
    }
}
