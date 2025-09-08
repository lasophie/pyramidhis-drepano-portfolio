<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
* @OA\Schema(schema="MedicamentPostRequest")
* {
*   @OA\Property(
*     property="designation",
*     type="string",
*     description="Désignation du medicament"
*   ),
*   @OA\Property(
*     property="indication_therapeutique",
*     type="string",
*     description="Indication therapeutique du medicament"
*   ),
*   @OA\Property(
*     property="mise_en_garde",
*     type="string",
*     description="Mise en garde du medicament"
*   ),
*   @OA\Property(
*     property="adresse_fabriquant",
*     type="string",
*     description="Adresse du fabriquant du medicament"
*   ),
*   @OA\Property(
*     property="composition",
*     type="string",
*     description="Composition du medicament"
*   ),
*   @OA\Property(
*     property="excipient_notoire",
*     type="string",
*     description="Excipient notoire du medicament"
*   ),
*   @OA\Property(
*     property="voie_administration",
*     type="string",
*     description="Voie d'administration du medicament"
*   ),
*   @OA\Property(
*     property="description",
*     type="string",
*     description="Description du medicament"
*   ),
*   @OA\Property(
*     property="tarif",
*     type="integer",
*     description="Prix du medicament"
*   ),
*   @OA\Property(
*     property="image",
*     type="string",
*     description="Image du medicament"
*   )

* }
*/
class MedicamentPostRequest extends FormRequest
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
        'designation' => 'filled|required|string|max:45',
        "indication_therapeutique" => 'filled|string|max:45',
        "mise_en_garde" => 'filled|string|max:45',
        "adresse_fabriquant" => 'filled|string|max:45',
        "composition" => 'filled|string|max:45',
        "excipient_notoire" => 'filled|string|max:45',
        "voie_administration" => 'filled|string|max:45',
        "description" => 'filled|string|max:45',
        "tarif" => 'filled|integer',
        "image" => 'filled|string|max:45'
    ];
  }
}
