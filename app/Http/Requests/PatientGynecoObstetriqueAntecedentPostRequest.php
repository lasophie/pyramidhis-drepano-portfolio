<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="PatientGynecoObstetriqueAntecedentPostRequest")
* {
*   @OA\Property(
*     property="gyneco_obstetrique_antecedent_id",
*     type="integer",
*     description="Identifiant du gyneco_obstetrique_antecedent"
*   ),     
*   @OA\Property(
*     property="patient_id",
*     type="integer",
*     description="Identifiant du patient"
*   ),
*   @OA\Property(
*     property="note",
*     type="string",
*     description="Note"
*   ), 

* }
*/
class PatientGynecoObstetriqueAntecedentPostRequest extends FormRequest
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
    'gyneco_obstetrique_antecedent_id' => 'filled|required|integer',
    'patient_id'=>'filled|required|integer',
    'note'=>'filled|required|string'
    ];
  }
}