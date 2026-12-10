<?php

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
    protected $table         = 'clientes';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['nome', 'documento', 'email', 'telefone', 'endereco', 'ativo'];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    protected $validationRules = [
        'nome' => 'required|min_length[2]|max_length[180]',
        'email' => 'permit_empty|valid_email',
    ];

    protected $validationMessages = [
        'nome' => [
            'required' => 'Informe o nome do cliente.',
        ],
    ];

    public function ativos()
    {
        return $this->where('ativo', 1)->orderBy('nome', 'ASC')->findAll();
    }
}
