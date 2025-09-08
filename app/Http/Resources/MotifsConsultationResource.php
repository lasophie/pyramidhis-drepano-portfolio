<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="MotifsConsultation")
* { @OA\Property(
*     property="motif_id",
*     type="integer",
*     description="Identifiant du motif"
*   ),     
*   @OA\Property(
*     property="consultation_id",
*     type="integer",
*     description="Identifiant de la consultation"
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

class MotifsConsultationResource extends JsonResource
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
        'motif_id' => $this->motif_id,
        'consultation_id' => $this->consultation_id,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
