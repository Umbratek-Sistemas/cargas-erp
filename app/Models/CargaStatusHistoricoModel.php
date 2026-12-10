<?php

namespace App\Models;

use CodeIgniter\Model;

class CargaStatusHistoricoModel extends Model
{
    protected $table         = 'carga_status_historico';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['carga_id', 'status', 'observacao', 'usuario_id'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $returnType    = 'array';

    public function porCarga(int $cargaId)
    {
        return $this->select('carga_status_historico.*, users.name as usuario_nome')
            ->join('users', 'users.id = carga_status_historico.usuario_id', 'left')
            ->where('carga_id', $cargaId)
            ->orderBy('carga_status_historico.id', 'DESC')
            ->findAll();
    }
}
