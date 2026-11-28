<?php
// الدرس 12 - الملف 1: Factory Pattern

// مكان واحد مسؤول عن إنشاء الأوبجيكتس
interface ExportDriver
{
    public function export(array $rows): string;
}

class CsvDriver implements ExportDriver
{
    public function export(array $rows): string
    {
        return 'CSV: ' . count($rows) . ' صف';
    }
}

class ExcelDriver implements ExportDriver
{
    public function export(array $rows): string
    {
        return 'Excel: ' . count($rows) . ' صف';
    }
}

// الـ factory هو اللي يقرر إزاي يبني الكلاس
class ExporterFactory
{
    public static function make(string $format): ExportDriver
    {
        return match ($format) {
            'csv' => new CsvDriver(),
            'excel' => new ExcelDriver(),
            default => throw new InvalidArgumentException("صيغة مش معروفة: {$format}"),
        };
    }
}

// الكود المستخدم مش بيعمل new بنفسه
echo ExporterFactory::make('csv')->export([1, 2, 3]), PHP_EOL;
echo ExporterFactory::make('excel')->export([1, 2, 3]), PHP_EOL;

// في Laravel: هيلبر app() بيشتغل factory جوا الكونتينر
// والـ model factories في الاختبارات
// الإنشاء اتغير؟ عدّل مكان واحد بس
