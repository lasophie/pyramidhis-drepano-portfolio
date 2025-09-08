<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="LitPatchRequest")
* { 
*   @OA\Property(
*     property="numero",
*     type="string",
*     description="numero du lit"
*   ),
*   @OA\Property(
*     property="marque",
*     type="string",
*     description="Marque du lit"
*   ),
*   @OA\Property(
*     property="model",
*     type="string",
*     description="Model du lit"
*   ),
*   @OA\Property(
*     property="serie",
*     type="string",
*     description="Serie du lit"
*   ),
*   @OA\Property(
*     property="description",
*     type="string",
*     description="Description du lit"
*   ),
*   @OA\Property(
*     property="etat",
*     type="string",
*     description="Etat du lit"
*   ),
*   @OA\Property(
*     property="disponibilite",
*     type="string",
*     description="disponibilite du lit"
*   ),
*   @OA\Property(
*     property="date_acquisition",
*     type="string",
*     description="date d'acquisition du lit"
*   ),
*   @OA\Property(
*     property="date_derniere_maintenance",
*     type="string",
*     description="Date derniere maintenance du lit"
*   ),
*   @OA\Property(
*     property="nombre_fois_maintenance",
*     type="string",
*     description="Nombre fois maintenancedu lit"
*   ),
*   @OA\Property(
*     property="salle_id",
*     type="integer",
*     description="ID de la salle de reference "
*   ),

*
* }
*/
class LitPatchRequest extends FormRequest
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
    'marque' => 'filled|required|string|max:45',
    'model' => 'filled|required|string|max:45',
    'serie' => 'filled|required|string|max:45',
    'description' => 'filled|required|string|max:45',
    'etat' => 'filled|required|string|max:45',
    'disponibilite' => 'filled|required|string|max:45',
    'date_acquisition' => 'filled|required|string|max:45',
    'date_derniere_maintenance' => 'filled|required|string|max:45',
    'nombre_fois_maintenance' => 'filled|required|string|max:45',
    'salle_id'=>'filled|integer'
    ];
  }
}