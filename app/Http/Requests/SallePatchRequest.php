<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="SallePatchRequest")
* { 
*   @OA\Property(
*     property="numero",
*     type="string",
*     description="Numero de la salle"
*   ),
*
* }
*/
class SallePatchRequest extends FormRequest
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
    'numero' => 'filled|required|string|max:45'
    ];
  }
}