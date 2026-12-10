<?php

namespace App\Models;

use CodeIgniter\Model;

class NotaFiscalModel extends Model
{
    protected $table         = 'notas_fiscais';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['carga_id', 'numero', 'serie', 'chave_acesso', 'valor', 'data_emissao', 'arquivo'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $returnType    = 'array';

    protected $validationRules = [
        'numero'       => 'required|max_length[20]',
        'chave_acesso' => 'permit_empty|exact_length[44]|numeric',
        'valor'        => 'permit_empty|decimal',
    ];

    protected $validationMessages = [
        'numero'       => ['required' => 'Informe o número da NF.'],
        'chave_acesso' => ['exact_length' => 'A chave de acesso deve ter 44 dígitos.'],
    ];

    public function porCarga(int $cargaId)
    {
        return $this->where('carga_id', $cargaId)->orderBy('id', 'DESC')->findAll();
    }
}
