<?php
use PHPUnitFrameworkTestCase;
use AppAuth;

class TestAuth extends TestCase
{
    public function testLogin()
    {
        // اتصال بقاعدة بيانات اختبارية
        $auth = new Auth();
        $result = $auth->login('username', 'password');
        $this->assertTrue($result);
    }

    public function testRegister()
    {
        // استخدام مocking
        $auth = $this->getMockBuilder(Auth::class)
            ->getMock();
        $auth->expects($this->once())
            ->method('register')
            ->with('username', 'password')
            ->willReturn(true);
        $result = $auth->register('username', 'password');
        $this->assertTrue($result);
    }

    public function testLogout()
    {
        // استخدام مocking
        $auth = $this->getMockBuilder(Auth::class)
            ->getMock();
        $auth->expects($this->once())
            ->method('logout')
            ->willReturn(true);
        $result = $auth->logout();
        $this->assertTrue($result);
    }
}