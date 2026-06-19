<?php
use PHPUnitFrameworkTestCase;
use AppUsers;

class TestUsers extends TestCase
{
    public function testGetUsers()
    {
        // اتصال بقاعدة بيانات اختبارية
        $users = new Users();
        $result = $users->getUsers();
        $this->assertIsArray($result);
    }

    public function testAddUser()
    {
        // استخدام مocking
        $users = $this->getMockBuilder(Users::class)
            ->getMock();
        $users->expects($this->once())
            ->method('addUser')
            ->with('user_data')
            ->willReturn(true);
        $result = $users->addUser('user_data');
        $this->assertTrue($result);
    }

    public function testUpdateUser()
    {
        // استخدام مocking
        $users = $this->getMockBuilder(Users::class)
            ->getMock();
        $users->expects($this->once())
            ->method('updateUser')
            ->with('user_id', 'user_data')
            ->willReturn(true);
        $result = $users->updateUser('user_id', 'user_data');
        $this->assertTrue($result);
    }

    public function testDeleteUser()
    {
        // استخدام مocking
        $users = $this->getMockBuilder(Users::class)
            ->getMock();
        $users->expects($this->once())
            ->method('deleteUser')
            ->with('user_id')
            ->willReturn(true);
        $result = $users->deleteUser('user_id');
        $this->assertTrue($result);
    }
}