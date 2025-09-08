<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="Ordonnance")
* { @OA\Property(
*     property="id",
*     type="integer",
*     description="ID de l'ordonnance"
*   ),     
*   @OA\Property(
*     property="date_prescription",
*     type="string",
*     description="Date de préscription"
*   ),
*   @OA\Property(
*     property="duree_traitement",
*     type="integer",
*     description="Durée de traitement"
*   ),
*   @OA\Property(
*     property="consultation_id",
*     type="integer",
*     description="ID de consultation de référence"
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

class OrdonnanceResource extends JsonResource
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
        'date_prescription' => $this->date_prescription,
        'duree_traitement'=>$this->duree_traitement,
        'consultation_id'=>$this->consultation_id,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
        ];
    }
}
