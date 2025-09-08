<?php
 
namespace App\Http\Requests;
 
use Illuminate\Foundation\Http\FormRequest;
 
/**
* @OA\Schema(schema="ProtocoleOperatoirePostRequest")
* {
*   @OA\Property(
*     property="anesthesiste",
*     type="string",
*     description="Anesthesiste du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="indication",
*     type="string",
*     description="Indication du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="resultat_vpa_id",
*     type="integer",
*     description="resultat_vpa_id du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="compte_rendu",
*     type="string",
*     description="compte_rendu du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="soins_post_operatoire",
*     type="string",
*     description="soins_post_operatoire du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="date",
*     type="string",
*     description="date du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="heure",
*     type="string",
*     description="heure du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="check_list",
*     type="string",
*     description="check_list du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="aides_operateurs",
*     type="string",
*     description="aides_operateurs du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="complications",
*     type="string",
*     description="complications du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="medecin_id",
*     type="integer",
*     description="medecin_id du ProtocoleOperatoire"
*   ),

* }
*/
class ProtocoleOperatoirePostRequest extends FormRequest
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
    'anesthesiste' => 'filled|required|string|max:45',
    'indication' => 'filled|required|string|max:45',
    'resultat_vpa_id'=>'filled|integer',
    'compte_rendu' => 'filled|required|string|max:45',
    'soins_post_operatoire' => 'filled|required|string|max:45',
    'date' => 'filled|required|string|max:45',
    'heure' => 'filled|required|string|max:45',
    'check_list' => 'filled|required|string|max:45',
    'aides_operateurs' => 'filled|required|string|max:45',
    'complications' => 'filled|required|string|max:45',
    'medecin_id'=>'filled|integer'
    ];
  }
}