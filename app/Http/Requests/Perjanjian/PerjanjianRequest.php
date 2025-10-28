<?php

namespace App\Http\Requests\Perjanjian;

use Illuminate\Foundation\Http\FormRequest;

class PerjanjianRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   *
   * @return bool
   */
  public function authorize()
  {
    return true;
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array
   */
  public function rules()
  {
    return [
      'dokter_id' => 'required|exists:dokters,id',
      'waktu_perjanjian' => 'required|string',
      'pasien_id' => 'required|exists:users,id',
    ];
  }
}
