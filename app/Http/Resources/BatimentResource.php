<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="Batiment")
* { @OA\Property(
*     property="id",
*     type="integer",
*     description="ID du batiment"
*   ),     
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

class BatimentResource extends JsonResource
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
        'type' => $this->type,
        'localisation' => $this->localisation,
        'intitule' => $this->intitule,
        'description' => $this->description,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
