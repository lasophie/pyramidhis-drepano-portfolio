<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="BatimentPatchRequest")
* { 
*   @OA\Property(
*     property="type",
*     type="string",
*     description="Type de batiment"
*   ),
*   @OA\Property(
*     property="localisation",
*     type="string",
*     description="Localisation du batiment"
*   ),
*   @OA\Property(
*     property="intitule",
*     type="string",
*     description="Intitulé du batiment"
*   ),
*   @OA\Property(
*     property="description",
*     type="string",
*     description="Description du batiment"
*   ),
*
* }
*/
class BatimentPatchRequest extends FormRequest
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
        'type' => 'filled|required|string|max:45',
        'localisation' => 'filled|required|string|max:45',
        'intitule' => 'filled|required|string|max:45',
        'description' => 'filled|required|string|max:45'
    ];
  }
}