<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="GynecoObstetriqueAntecedentPostRequest")
* {
*   @OA\Property(
*     property="designation",
*     type="string",
*     description="Désignation du Gyneco Obstetrique Antecedent"
*   ) 
* }
*/
class GynecoObstetriqueAntecedentPostRequest extends FormRequest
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
    'designation' => 'filled|required|string',
    
    ];
  }
}