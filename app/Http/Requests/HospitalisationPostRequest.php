<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="HospotalisationPostRequest")
* {
*   @OA\Property(
*     property="date_debut",
*     type="string",
*     description="Date de debut"
*   ),
*
*   @OA\Property(
*     property="demande_hospitalisation_id",
*     type="integer",
*     description="identifient de référence dans la table demande_hospitalisation"
*   ) 

* }
*/
class HospitalisationPostRequest extends FormRequest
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
    'date_debut' => 'filled|required|string|max:45',
    'demande_hospitalisation_id'=>'filled|integer'
    ];
  }
}