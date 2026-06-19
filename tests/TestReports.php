<?php
use PHPUnitFrameworkTestCase;
use AppReports;

class TestReports extends TestCase
{
    public function testGetReports()
    {
        // اتصال بقاعدة بيانات اختبارية
        $reports = new Reports();
        $result = $reports->getReports();
        $this->assertIsArray($result);
    }

    public function testAddReport()
    {
        // استخدام مocking
        $reports = $this->getMockBuilder(Reports::class)
            ->getMock();
        $reports->expects($this->once())
            ->method('addReport')
            ->with('report_data')
            ->willReturn(true);
        $result = $reports->addReport('report_data');
        $this->assertTrue($result);
    }

    public function testUpdateReport()
    {
        // استخدام مocking
        $reports = $this->getMockBuilder(Reports::class)
            ->getMock();
        $reports->expects($this->once())
            ->method('updateReport')
            ->with('report_id', 'report_data')
            ->willReturn(true);
        $result = $reports->updateReport('report_id', 'report_data');
        $this->assertTrue($result);
    }

    public function testDeleteReport()
    {
        // استخدام مocking
        $reports = $this->getMockBuilder(Reports::class)
            ->getMock();
        $reports->expects($this->once())
            ->method('deleteReport')
            ->with('report_id')
            ->willReturn(true);
        $result = $reports->deleteReport('report_id');
        $this->assertTrue($result);
    }
}