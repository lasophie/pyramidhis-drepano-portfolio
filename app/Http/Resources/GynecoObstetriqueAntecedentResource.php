<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="GynecoObstetriqueAntecedent")
* { @OA\Property(
*     property="id",
*     type="integer",
*     description="ID du Gyneco Obstetrique Antecedent"
*   ),       
*   @OA\Property(
*     property="designation",
*     type="string",
*     description="Désignation du Gyneco Obstetrique Antecedent"
*   ),
*    @OA\Property(
*     property="created_at",
*     type="string",
*     description="Date de création du Gyneco Obstetrique Antecedent"
*   ),
*   @OA\Property(
*     property="updated_at",
*     type="string",
*     description="Date du dernier mise à jour du Gyneco Obstetrique Antecedent"
*   )  
* }
*/

class GynecoObstetriqueAntecedentResource extends JsonResource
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
        'designation' => $this->designation,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
