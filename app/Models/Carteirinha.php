<?php
namespace App\Models;

class Carteirinha
{
    public ?int $card_id = null;
    public int $usr_id;
    public string $card_num;
    public ?string $card_dt_emission = null; // Data de emissão (pode ser nula)
    public ?string $card_valid = null; // Data de validade
    public ?string $card_qr = null; // Código QR (equivalente ao código validador)
    public string $card_status; // 'EM' (Emitida), 'PE' (Pendente), etc.
    public string $card_emission_type; // Tipo de emissão (ex: 'PV' para Primeira Via)
    public ?string $card_url = null; // Caminho para o arquivo PDF
    
    // Dados do usuário
    public string $usr_nm; // Nome do usuário
    public string $usr_doc_cpf; // CPF do usuário
    public ?string $usr_dtn = null; // Data de nascimento
    public ?string $usr_blood = null; // Tipo sanguíneo
    public ?string $usr_cid = null; // Código CID
    public ?string $usr_doc_rg = null; // RG
    public ?string $usr_birthplace = null; // Naturalidade
    public ?string $usr_photo = null; // Foto do usuário (BLOB)
    
    // Propriedade para identificar o tipo de carteirinha
    public string $tipo; // 'TEA' ou 'FIBRO'
}
