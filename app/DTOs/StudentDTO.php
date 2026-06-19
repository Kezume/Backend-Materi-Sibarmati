<?php
namespace App\DTOs;

class StudentDTO
{
    public function __construct(
        public readonly string $nama,
        public readonly string $nim,
        public readonly string $status = 'active'
    ) {}
    
    public function toArray(): array
    {
        return [
            'nama' => $this->nama,
            'nim' => $this->nim,
            'status' => $this->status,
        ];
    }
}