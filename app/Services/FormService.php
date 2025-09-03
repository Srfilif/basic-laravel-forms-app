<?php

namespace App\Services;

use App\Models\Form;
use App\Models\FormField;
use App\Models\FormResponse;
use App\Models\FormResponseAnswer;
use Illuminate\Support\Facades\DB;

class FormService
{
    public function createFormWithFields(array $formData, array $fieldsData): Form
    {
        return DB::transaction(function () use ($formData, $fieldsData) {
            $form = Form::create($formData);

            foreach ($fieldsData as $index => $fieldData) {
                $field = FormField::create([
                    'form_id' => $form->id,
                    'type' => $fieldData['type'],
                    'label' => $fieldData['label'],
                    'placeholder' => $fieldData['placeholder'] ?? null,
                    'required' => $fieldData['required'] ?? false,
                    'order' => $index + 1,
                ]);

                if (isset($fieldData['options']) && !empty($fieldData['options'])) {
                    foreach ($fieldData['options'] as $optionIndex => $optionValue) {
                        $field->options()->create([
                            'option_value' => $optionValue,
                            'order' => $optionIndex + 1,
                        ]);
                    }
                }
            }

            return $form;
        });
    }

    public function submitResponse(Form $form, array $responseData): FormResponse
    {
        return DB::transaction(function () use ($form, $responseData) {
            $response = FormResponse::create([
                'form_id' => $form->id,
                'submitted_at' => now(),
            ]);

            foreach ($responseData as $fieldId => $value) {
                $answerValue = is_array($value) ? json_encode($value) : $value;

                FormResponseAnswer::create([
                    'form_response_id' => $response->id,
                    'form_field_id' => $fieldId,
                    'answer_value' => $answerValue,
                ]);
            }

            return $response;
        });
    }

    public function getFormStatistics(Form $form): array
    {
        $responses = $form->responses()->with('answers')->get();
        $fields = $form->fields()->with('options')->get();

        $statistics = [];

        foreach ($fields as $field) {
            $fieldStats = [
                'field_id' => $field->id,
                'label' => $field->label,
                'type' => $field->type,
                'total_responses' => 0,
                'data' => []
            ];

            $answers = $responses->flatMap->answers->where('form_field_id', $field->id);
            $fieldStats['total_responses'] = $answers->count();

            if (in_array($field->type, ['select', 'radio'])) {
                // Para campos de opción única
                $valueCounts = $answers->groupBy('answer_value')->map->count();
                $fieldStats['data'] = $valueCounts->toArray();
            } elseif ($field->type === 'checkbox') {
                // Para checkboxes múltiples
                $allValues = [];
                foreach ($answers as $answer) {
                    $values = json_decode($answer->answer_value, true);
                    if (is_array($values)) {
                        $allValues = array_merge($allValues, $values);
                    }
                }
                $fieldStats['data'] = array_count_values($allValues);
            } else {
                // Para campos de texto
                $fieldStats['data'] = $answers->pluck('answer_value')->take(10)->toArray();
            }

            $statistics[] = $fieldStats;
        }

        return $statistics;
    }
}