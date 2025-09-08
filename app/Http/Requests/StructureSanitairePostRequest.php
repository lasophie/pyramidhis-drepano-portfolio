<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
* @OA\Schema(schema="StructureSanitairePostRequest")
* {
*   @OA\Property(
*     property="nom",
*     type="string",
*     description="Nom de la structure sanitaire"
*   ),
*   @OA\Property(
*     property="directeur",
*     type="string",
*     description="Directeur de la structure sanitaire"
*   ),
*   @OA\Property(
*     property="adresse",
*     type="string",
*     description="Adresse de la structure sanitaire"
*   ),
*   @OA\Property(
*     property="fax",
*     type="string",
*     description="Fax de la structure sanitaire"
*   ),
*   @OA\Property(
*     property="telephone",
*     type="string",
*     description="Telephone de la structure sanitaire"
*   ),
*   @OA\Property(
*     property="departement_id",
*     type="integer",
*     description="Departement_id de la structure sanitaire"
*   ),
*

* }
*/
class StructureSanitairePostRequest extends FormRequest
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
    'nom' => 'filled|required|string|max:45',
    'directeur' => 'filled|string|max:45',
    'adresse' => 'filled|string|max:45',
    'fax' => 'filled|string|max:45',
    'telephone' => 'filled|string|max:45',
    'departement_id'=>'filled|integer'
    ];
  }
}
