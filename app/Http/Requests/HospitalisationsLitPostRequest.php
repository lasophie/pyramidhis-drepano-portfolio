<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="HospitalisationsLitPostRequest")
* {
*   @OA\Property(
*     property="date_liberation",
*     type="string",
*     description="Date liberation"
*   ), 
*   @OA\Property(
*     property="major_id",
*     type="integer",
*     description="Identifiant du major"
*   ),     
*   @OA\Property(
*     property="lit_id",
*     type="integer",
*     description="Identifiant du lit"
*   ),
*   @OA\Property(
*     property="hospitalisation_id",
*     type="integer",
*     description="Identifiant de l'hospitalisation"
*   ), 

* }
*/
class HospitalisationsLitPostRequest extends FormRequest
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
    'date_liberation' => 'filled|required|string|max:45',
    'major_id' => 'filled|required|integer',
    'lit_id'=>'filled|required|integer',
    'hospitalisation_id'=>'filled|required|integer'
    ];
  }
}