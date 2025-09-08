<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="Constante")
* {  @OA\Property(
*     property="id",
*     type="integer",
*     description="Identifiant"
*   ),
*    @OA\Property(
*     property="poids",
*     type="number",
*     description="Poids du patient"
*   ),
*    @OA\Property(
*     property="taille",
*     type="number",
*     description="Taille du patient"
*   ),
*    @OA\Property(
*     property="temperature",
*     type="number",
*     description="Temperature du patient"
*   ),
*    @OA\Property(
*     property="pression_arterielle",
*     type="number",
*     description="Pression Arterielle du patient"
*   ),
*    @OA\Property(
*     property="pouls",
*     type="integer",
*     description="Pouls du patient"
*   ),
*    @OA\Property(
*     property="frequence_respiratoire",
*     type="integer",
*     description="Fréquence Respiratoire du patient"
*   ),
*    @OA\Property(
*     property="glycemie_capillaire",
*     type="number",
*     description="Glycémie Capillaire du patient"
*   ), 
*    @OA\Property(
*     property="consultation_id",
*     type="integer",
*     description="Identifiant de la consultation"
*   ), 
*    @OA\Property(
*     property="infirmier_id",
*     type="integer",
*     description="Identifiant de l'infirmier en charge du patient"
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

class ConstanteResource extends JsonResource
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
        'poids' => $this->poids,
        'taille'=>$this->taille,
        'temperature'=>$this->temperature,
        'pression_arterielle'=>$this->pression_arterielle,
        'pouls'=>$this->pouls,
        'frequence_respiratoire'=>$this->frequence_respiratoire,
        'glycemie_capillaire'=>$this->glycemie_capillaire,
        'consultation_id'=>$this->consultation_id,
        'infirmier_id'=>$this->infirmier_id,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
