<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="Medicament")
* { @OA\Property(
*     property="id",
*     type="integer",
*     description="ID du medicament"
*   ),     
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

class MedicamentResource extends JsonResource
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
        'designation' => $this->designation,
        'indication_therapeutique'=>$this->indication_therapeutique,
        'mise_en_garde'=>$this->mise_en_garde,
        'adresse_fabriquant'=>$this->adresse_fabriquant,
        'composition'=>$this->composition,
        'excipient_notoire'=>$this->excipient_notoire,
        'voie_administration'=>$this->voie_administration,
        'description'=>$this->description,
        'tarif'=>$this->tarif,
        'image'=>$this->image,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
