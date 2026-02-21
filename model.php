<?php


class SqlReqest{
}


class Model{
    public $table_name, $fields;

    function model_props_name(){
        return [ "table_name", "fields" ];
    }

    function select($reqest){
        $reflect = new ReflectionClass($this);
        $props = $reflect->getProperties(ReflectionProperty::IS_PUBLIC);

        $select_func = function ($p) {
            return $p->getName();
        };
        $filter_func = function ($p) {
            return !in_array($p->getName(), $this->model_props_name());
        };

        $qerry = "select " . join(", ", array_map($select_func, array_filter($props, $filter_func)));

        $qerry = $qerry . " from " . $this->table_name;
        if($reqest->condiotions != null){
            $qerry = $qerry . " where " . $reqest->condiotions;
        }

        if($reqest->order){
            $qerry = $qerry . " order by " . $reqest->order;
        }

        $data = Db::select($qerry);
        $result = array();

        if($data->num_rows > 0){
            while($row = mysqli_fetch_array($data)){
                $instance = $reflect->newInstance();
                foreach($props as $prop){
                    $prop->setValue($instance, $row[$prop->getName()]);
                }
                array_push($result, $instance);
            }
        }

        $data->free();

        return $result;
    }
}