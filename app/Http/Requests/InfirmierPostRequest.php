<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="InfirmierPostRequest")
* {
*   @OA\Property(
*     property="matricule",
*     type="string",
*     description="Matricule de l'infirmier"
*   ),
*
*   @OA\Property(
*     property="employer_id",
*     type="integer",
*     description="identifient de référence dans la table employer"
*   ) 

* }
*/
class InfirmierPostRequest extends FormRequest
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
    'matricule' => 'filled|required|string|max:45',
    'employer_id'=>'filled|integer'
    ];
  }
}