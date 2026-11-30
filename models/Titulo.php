<?php
declare(strict_types=1);
final class Titulo
{
    private PDO $db;
    private const FIELDS = ['titulo','tipo','id_pub','precio','avance','total_ventas','notas','fecha_pub','contrato'];
    public function __construct(PDO $db) { $this->db = $db; }
    public function getAll(): array { return $this->db->query('SELECT t.*, p.nombre_pub FROM titulos t LEFT JOIN publicadores p ON p.id_pub=t.id_pub ORDER BY t.titulo')->fetchAll(); }
    public function getById(string $id): ?array { $s=$this->db->prepare('SELECT * FROM titulos WHERE id_titulo=:id');$s->execute(['id'=>$id]);return $s->fetch()?:null; }
    public function getPublishers(): array { return $this->db->query('SELECT id_pub,nombre_pub FROM publicadores ORDER BY nombre_pub')->fetchAll(); }
    public function create(array $d): void { $sql='INSERT INTO titulos (id_titulo,'.implode(',',self::FIELDS).') VALUES (:id_titulo,'.implode(',',array_map(fn($f)=>':'.$f,self::FIELDS)).')';$v=$this->data($d);$v['id_titulo']=trim((string)$d['id_titulo']);$this->db->prepare($sql)->execute($v); }
    public function update(string $id,array $d): void { $sql='UPDATE titulos SET '.implode(',',array_map(fn($f)=>"$f=:$f",self::FIELDS)).' WHERE id_titulo=:where_id';$v=$this->data($d);$v['where_id']=$id;$this->db->prepare($sql)->execute($v); }
    public function delete(string $id): void { $this->db->prepare('DELETE FROM titulos WHERE id_titulo=:id')->execute(['id'=>$id]); }
    private function data(array $d): array { $v=[];foreach(self::FIELDS as $f){$x=trim((string)($d[$f]??''));$v[$f]=$x===''&&in_array($f,['precio','avance','total_ventas'],true)?null:$x;}return $v; }
}
