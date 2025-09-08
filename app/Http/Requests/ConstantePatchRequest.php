<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;

/**
* @OA\Schema(schema="ConstantePatchRequest")
* {  @OA\Property(
*     property="poids",
*     type="number",
*     description="Poids du patient"
*   ),
*    @OA\Property(
*     property="taille",
*     type="number",
*     description="Taille du patient"
*   ),
*    @OA\Property(
*     property="temperature",
*     type="number",
*     description="Temperature du patient"
*   ),
*    @OA\Property(
*     property="pression_arterielle",
*     type="number",
*     description="Pression Arterielle du patient"
*   ),
*    @OA\Property(
*     property="pouls",
*     type="integer",
*     description="Pouls du patient"
*   ),
*    @OA\Property(
*     property="frequence_respiratoire",
*     type="integer",
*     description="Fréquence Respiratoire du patient"
*   ),
*    @OA\Property(
*     property="glycemie_capillaire",
*     type="number",
*     description="Glycémie Capillaire du patient"
*   ),
*    @OA\Property(
*     property="infirmier_id",
*     type="integer",
*     description="Identifiant de l'infirmier en charge du patient"
*   )
* }
*/
class ConstantePatchRequest extends FormRequest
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
        'poids' => 'filled|numeric',
        'taille' => 'filled|numeric',
        'temperature' => 'filled|required|numeric',
        'pression_arterielle_max' => 'filled|numeric',
        'pouls' => 'filled|numeric',
        'frequence_respiratoire' => 'filled|numeric',
        'glycemie_capillaire' => 'filled|numeric',
        'infirmier_id' => 'filled|required|integer'
        ];
  }
}
