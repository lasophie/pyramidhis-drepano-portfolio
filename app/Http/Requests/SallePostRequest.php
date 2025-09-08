<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="SallePostRequest")
* {
*   @OA\Property(
*     property="numero",
*     type="string",
*     description="Numero de la salle"
*   ),
*
*   @OA\Property(
*     property="batiment_id",
*     type="integer",
*     description="identifient de référence dans la table batiment"
*   ) 

* }
*/
class SallePostRequest extends FormRequest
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
    'numero' => 'filled|required|string|max:45',
    'batiment_id'=>'filled|integer'
    ];
  }
}