<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="Transfert")
* { @OA\Property(
*     property="id",
*     type="integer",
*     description="ID de la transfert"
*   ),     
*   @OA\Property(
*     property="motif",
*     type="string",
*     description="Motif de la transfert"
*   ),
*   @OA\Property(
*     property="date",
*     type="string",
*     description="Date de la transfert"
*   ),
*   @OA\Property(
*     property="consultation_id",
*     type="integer",
*     description="Consultation de la transfert"
*   ),
*   @OA\Property(
*     property="medecin_id",
*     type="integer",
*     description="Medecin de la transfert"
*   ),
*   @OA\Property(
*     property="structure_sanitaire_id",
*     type="integer",
*     description="Structure sanitaire de la transfert"
*   ),
*   @OA\Property(
*     property="service_id",
*     type="integer",
*     description="Service de la transfert"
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

class TransfertResource extends JsonResource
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
        'motif' => $this->motif,
        'date'=>$this->date,
        'consultation_id'=>$this->consultation_id,
        'medecin_id'=>$this->medecin_id,
        'structure_sanitaire_id'=>$this->structure_sanitaire_id,
        'service_id'=>$this->service_id,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
