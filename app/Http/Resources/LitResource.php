<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="Lit")
* { @OA\Property(
*     property="id",
*     type="integer",
*     description="ID du lit"
*   ),     
*   @OA\Property(
*     property="numero",
*     type="string",
*     description="numero du lit"
*   ),
*   @OA\Property(
*     property="marque",
*     type="string",
*     description="Marque du lit"
*   ),
*   @OA\Property(
*     property="model",
*     type="string",
*     description="Model du lit"
*   ),
*   @OA\Property(
*     property="serie",
*     type="string",
*     description="Serie du lit"
*   ),
*   @OA\Property(
*     property="description",
*     type="string",
*     description="Description du lit"
*   ),
*   @OA\Property(
*     property="etat",
*     type="string",
*     description="Etat du lit"
*   ),
*   @OA\Property(
*     property="disponibilite",
*     type="string",
*     description="disponibilite du lit"
*   ),
*   @OA\Property(
*     property="date_acquisition",
*     type="string",
*     description="date d'acquisition du lit"
*   ),
*   @OA\Property(
*     property="date_derniere_maintenance",
*     type="string",
*     description="Date derniere maintenance du lit"
*   ),
*   @OA\Property(
*     property="nombre_fois_maintenance",
*     type="string",
*     description="Nombre fois maintenancedu lit"
*   ),
*   @OA\Property(
*     property="salle_id",
*     type="integer",
*     description="ID de la salle de reference "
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

class LitResource extends JsonResource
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
        'marque' => $this->marque,
        'model' => $this->model,
        'serie' => $this->serie,
        'description' => $this->description,
        'etat' => $this->etat,
        'disponibilite' => $this->disponibilite,
        'date_acquisition' => $this->date_acquisition,
        'date_derniere_maintenance' => $this->date_derniere_maintenance,
        'nombre_fois_maintenance' => $this->nombre_fois_maintenance,
        'salle_id'=>$this->salle_id,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
