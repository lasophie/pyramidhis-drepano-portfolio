<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="StructureSanitaires")
* { @OA\Property(
*     property="id",
*     type="integer",
*     description="ID de la structure sanitaire"
*   ),     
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
*     description="L'adresse de la structure sanitaire"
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
*     description="departement_id de la structure sanitaire"
*   ),
*    @OA\Property(
*     property="created_at",
*     type="string",
*     description="Date de création"
*   ),
*   @OA\Property(
*     property="updated_at",
*     type="string",
*     description="Date du dernier mise à jour"
*   )  
* }
*/

class StructureSanitaireResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
        'id' => $this->id,
        'nom' => $this->nom,
        'directeur' => $this->directeur,
        'adresse' => $this->adresse,
        'fax' => $this->fax,
        'telephone' => $this->telephone,
        'departement_id' => $this->departement_id,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
