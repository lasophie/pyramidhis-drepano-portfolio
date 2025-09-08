<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="OrdonnancesMedicament")
* { 
*    @OA\Property(
*     property="ordonnance_id",
*     type="integer",
*     description="ID de l'ordonnance"
*   ), 
*    @OA\Property(
*     property="medicament_id",
*     type="integer",
*     description="ID de medicament"
*   ),     
*   @OA\Property(
*     property="forme",
*     type="string",
*     description="Forme"
*   ),
*   @OA\Property(
*     property="quantite",
*     type="string",
*     description="Quantite"
*   ),
*   @OA\Property(
*     property="posologie",
*     type="string",
*     description="posologie"
*   ),
*   @OA\Property(
*     property="duree_traitement",
*     type="string",
*     description="Duree de traitement"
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

class OrdonnancesMedicamentResource extends JsonResource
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
        'ordonnance_id' => $this->ordonnance_id,
        'medicament_id' => $this->medicament_id,
        'forme' => $this->forme,
        'quantite' => $this->quantite,
        'posologie' => $this->posologie,
        'duree_traitement' => $this->duree_traitement,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
