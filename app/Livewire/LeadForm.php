<?php

namespace App\Livewire;

use App\Enums\BusinessType;
use App\Models\Lead;
use Livewire\Component;
use Livewire\WithFileUploads;

class LeadForm extends Component
{
    use WithFileUploads;

     // تعريف متغيرات الفورم العقاري
    public string $name = '';
    public string $phone = '';
    public string $category = 'residential'; // سكني أو تجاري إداري
    public string $property_type = '';       // شقة، فيلا، تجاري، إداري
    public string $district = '';            // تجمع، عاصمة، إلخ
    public $area = '';                       // المساحة بالمتر
    public $budget = '';                     // الميزانية
    public $down_payment = '';               // الدفعة المقدمة
    public $installment_years = '';          // عدد سنوات التقسيط
    public bool $interested = false;          // مهتم بالتواصل
    public bool $isSubmitted = false;

    // قواعد التحقق
    protected $rules = [
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:50',
        'category' => 'required|string',
        'property_type' => 'required|string',
        'district' => 'required|string',
        'area' => 'required|numeric|min:1',
        'budget' => 'required|numeric|min:0',
        'down_payment' => 'required|numeric|min:0',
        'installment_years' => 'required|integer|min:0',
        'interested' => 'boolean',
    ];

    public function saveLead()
    {
        // 1. التحقق من البيانات
        $validatedData = $this->validate();

        // 2. حفظ البيانات في جدول leads
        Lead::create($validatedData);

        // 3. تفعيل شاشة النجاح
        $this->isSubmitted = true;
    }


    public function render()
    {
        return view('livewire.lead-form');
    }
}