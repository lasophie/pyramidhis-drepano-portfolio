<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="TransfertPostRequest")
* {
*   @OA\Property(
*     property="motif",
*     type="string",
*     description="Motif de la transfert"
*   ),
*   @OA\Property(
*     property="date",
*     type="string",
*     description="Date de la transfert"
*   ),
*   @OA\Property(
*     property="consultation_id",
*     type="integer",
*     description="Consultation de la transfert"
*   ),
*   @OA\Property(
*     property="medecin_id",
*     type="integer",
*     description="Medecin de la transfert"
*   ),
*   @OA\Property(
*     property="structure_sanitaire_id",
*     type="integer",
*     description="Structure sanitaire de la transfert"
*   ),
*   @OA\Property(
*     property="service_id",
*     type="integer",
*     description="Service de la transfert"
*   )
* }
*/
class TransfertPostRequest extends FormRequest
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
    'motif' => 'filled|required|string|max:45',
    'date' => 'filled|required|string|max:45',
    'consultation_id'=>'filled|integer',
    'medecin_id'=>'filled|integer',
    'structure_sanitaire_id'=>'filled|integer',
    'service_id'=>'filled|integer'
    ];
  }
}