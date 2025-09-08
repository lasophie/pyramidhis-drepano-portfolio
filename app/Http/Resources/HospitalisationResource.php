<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="Hospitalisation")
* { @OA\Property(
*     property="id",
*     type="integer",
*     description="ID hospitalisation"
*   ),     
*   @OA\Property(
*     property="date_debut",
*     type="string",
*     description=" de l'hospitalisation"
*   ),
*   @OA\Property(
*     property="demande_hospitalisation_id",
*     type="integer",
*     description="ID de demande_hospitalisation de référence"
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

class HospitalisationResource extends JsonResource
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
        'date_debut' => $this->date_debut,
        'demande_hospitalisation_id'=>$this->demande_hospitalisation_id,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
