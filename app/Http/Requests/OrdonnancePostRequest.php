<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="OrdonnancePostRequest")
* { 
*   @OA\Property(
*     property="date_prescription",
*     type="string",
*     description="Date de préscription de l'ordonnance"
*   ),
*   @OA\Property(
*     property="duree_traitement",
*     type="integer",
*     description="Durée de traitement"
*   ),
*   @OA\Property(
*     property="consultation_id",
*     type="interger",
*     description="consultation_id de référence"
*   ),
*
* }
*/
class OrdonnancePostRequest extends FormRequest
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
    'date_prescription' => 'filled|required|string|max:45',
    'duree_traitement' => 'filled|required|integer',
    'consultation_id' => 'filled|required|integer'
    ];
  }
}