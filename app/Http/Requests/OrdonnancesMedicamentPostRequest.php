<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="OrdonnancesMedicamentPostRequest")
* {
*    @OA\Property(
*     property="ordonnance_id",
*     type="integer",
*     description="ID de l'ordonnance"
*   ), 
*    @OA\Property(
*     property="medicament_id",
*     type="integer",
*     description="ID de medicament"
*   ),     
*   @OA\Property(
*     property="forme",
*     type="string",
*     description="Forme"
*   ),
*   @OA\Property(
*     property="quantite",
*     type="string",
*     description="Quantite"
*   ),
*   @OA\Property(
*     property="posologie",
*     type="string",
*     description="posologie"
*   ),
*   @OA\Property(
*     property="duree_traitement",
*     type="string",
*     description="Duree de traitement"
*   ),
* }
*/
class OrdonnancesMedicamentPostRequest extends FormRequest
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
    'ordonnance_id' => 'filled|required|integer',
    'medicament_id' => 'filled|required|integer',
    'forme' => 'filled|required|string|max:45',
    'quantite' => 'filled|required|string|max:45',
    'posologie' => 'filled|required|string|max:45',
    'duree_traitement' => 'filled|required|string|max:45'
    ];
  }
}