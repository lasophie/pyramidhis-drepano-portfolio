<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="MotifsConsultationPostRequest")
* {
*   @OA\Property(
*     property="motif_id",
*     type="integer",
*     description="Identifiant du motif"
*   ),
*
*   @OA\Property(
*     property="consultation_id",
*     type="integer",
*     description="Identifiant de la consultation"
*   ) 

* }
*/
class MotifsConsultationPostRequest extends FormRequest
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
    'motif_id' => 'filled|required|integer',
    'consultation_id'=>'filled|required|integer'
    ];
  }
}