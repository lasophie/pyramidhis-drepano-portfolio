<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="PatientGynecoObstetriqueAntecedent")
* { 
*   @OA\Property(
*     property="gyneco_obstetrique_antecedent_id",
*     type="integer",
*     description="Identifiant du gyneco_obstetrique_antecedent"
*   ),     
*   @OA\Property(
*     property="patient_id",
*     type="integer",
*     description="Identifiant du patient"
*   ),
*   @OA\Property(
*     property="note",
*     type="string",
*     description="Note"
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

class PatientGynecoObstetriqueAntecedentResource extends JsonResource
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
        'gyneco_obstetrique_antecedent_id' => $this->gyneco_obstetrique_antecedent_id,
        'patient_id' => $this->patient_id,
        'note' => $this->note,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
