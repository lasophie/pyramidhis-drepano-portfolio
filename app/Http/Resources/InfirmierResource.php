<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="Infirmier")
* { @OA\Property(
*     property="id",
*     type="integer",
*     description="ID de l'infirmier"
*   ),     
*   @OA\Property(
*     property="matricule",
*     type="string",
*     description="Matricule de l'infirmier"
*   ),
*   @OA\Property(
*     property="employer_id",
*     type="integer",
*     description="ID de l'employer de référence"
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

class InfirmierResource extends JsonResource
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
        'matricule' => $this->matricule,
        'employer_id'=>$this->employer_id,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
