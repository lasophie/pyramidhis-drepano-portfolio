<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="Salle")
* { @OA\Property(
*     property="id",
*     type="integer",
*     description="ID de la salle"
*   ),     
*   @OA\Property(
*     property="numero",
*     type="string",
*     description="Matricule de la salle"
*   ),
*   @OA\Property(
*     property="batiment_id",
*     type="integer",
*     description="ID du batiment de référence"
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

class SalleResource extends JsonResource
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
        'numero' => $this->numero,
        'batiment_id'=>$this->batiment_id,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
