<?php
declare(strict_types=1);
final class Tienda
{
    private PDO $db;
    private const FIELDS = ['nombre_tienda','direcc_tienda','ciudad','estado','pais','cod_postal','terminos'];
    public function __construct(PDO $db) { $this->db = $db; }
    public function getAll(): array { return $this->db->query('SELECT * FROM tiendas ORDER BY nombre_tienda')->fetchAll(); }
    public function getById(string $id): ?array { $s=$this->db->prepare('SELECT * FROM tiendas WHERE id_tienda=:id'); $s->execute(['id'=>$id]); return $s->fetch() ?: null; }
    public function create(array $d): void { $sql='INSERT INTO tiendas (id_tienda,'.implode(',',self::FIELDS).') VALUES (:id_tienda,'.implode(',',array_map(fn($f)=>':'.$f,self::FIELDS)).')'; $s=$this->db->prepare($sql); $s->execute($this->data($d,true)); }
    public function update(string $id,array $d): void { $sql='UPDATE tiendas SET '.implode(',',array_map(fn($f)=>"$f=:$f",self::FIELDS)).' WHERE id_tienda=:where_id'; $v=$this->data($d);$v['where_id']=$id;$this->db->prepare($sql)->execute($v); }
    public function delete(string $id): void { $this->db->prepare('DELETE FROM tiendas WHERE id_tienda=:id')->execute(['id'=>$id]); }
    private function data(array $d,bool $includeId=false): array { $v=[];foreach(self::FIELDS as $f)$v[$f]=trim((string)($d[$f]??'')); if($includeId)$v['id_tienda']=trim((string)($d['id_tienda']??'')); return $v; }
}
