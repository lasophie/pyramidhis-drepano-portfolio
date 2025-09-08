<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="HospitalisationsLit")
* { 
*   @OA\Property(
*     property="date_liberation",
*     type="string",
*     description="Date liberation"
*   ), 
*   @OA\Property(
*     property="major_id",
*     type="integer",
*     description="Identifiant du major"
*   ),     
*   @OA\Property(
*     property="lit_id",
*     type="integer",
*     description="Identifiant du lit"
*   ),
*   @OA\Property(
*     property="hospitalisation_id",
*     type="integer",
*     description="Identifiant de l'hospitalisation"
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

class HospitalisationsLitResource extends JsonResource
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
        'date_liberation' => $this->date_liberation,
        'major_id' => $this->major_id,
        'lit_id' => $this->lit_id,
        'hospitalisation_id' => $this->hospitalisation_id,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
