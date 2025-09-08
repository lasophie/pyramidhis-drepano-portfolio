<?php

namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* @OA\Schema(schema="ProtocoleOperatoire")
* { @OA\Property(
*     property="id",
*     type="integer",
*     description="ID du ProtocoleOperatoire"
*   ),     
*   @OA\Property(
*     property="anesthesiste",
*     type="string",
*     description="Anesthesiste du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="indication",
*     type="string",
*     description="Indication du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="resultat_vpa_id",
*     type="integer",
*     description="resultat_vpa_id du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="compte_rendu",
*     type="string",
*     description="compte_rendu du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="soins_post_operatoire",
*     type="string",
*     description="soins_post_operatoire du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="date",
*     type="string",
*     description="date du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="heure",
*     type="string",
*     description="heure du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="check_list",
*     type="string",
*     description="check_list du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="aides_operateurs",
*     type="string",
*     description="aides_operateurs du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="complications",
*     type="string",
*     description="complications du ProtocoleOperatoire"
*   ),
*   @OA\Property(
*     property="medecin_id",
*     type="integer",
*     description="medecin_id du ProtocoleOperatoire"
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

class ProtocoleOperatoireResource extends JsonResource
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
        'anesthesiste' => $this->anesthesiste,
        'indication'=>$this->indication,
        'resultat_vpa_id'=>$this->resultat_vpa_id,
        'compte_rendu'=>$this->compte_rendu,
        'soins_post_operatoire'=>$this->soins_post_operatoire,
        'date'=>$this->date,
        'heure'=>$this->heure,
        'check_list'=>$this->check_list,
        'aides_operateurs'=>$this->aides_operateurs,
        'complications'=>$this->complications,
        'medecin_id'=>$this->medecin_id,
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    
        ];
    }
}
