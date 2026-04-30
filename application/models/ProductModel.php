<?php
/**
 * menu Model
 * Author: Adriene Carre Amigable
 * Date Created : 5/10/2020
 * Version: 0.0.1
 */
 class ProductModel extends CI_Model{
    /**
     * This will authenticate the user
     * @param array payload 
    */
    public function getProducts($payload,$where){
        $this->db->select('products.*,product_type.productType,product_dimension.length,product_dimension.width,product_dimension.thickness');
        $this->db->from('products');
        $this->db->join('product_type', 'product_type.productTypeId = products.productTypeId','left');
        $this->db->join('product_dimension', 'product_dimension.productid = products.productid','left');
        $this->db->where($where);
        // $this->db->where_not_in('products.id', $notinids); // Add NOT IN condition
        $query = $this->db->get();
        return $query->result();
    }
    public function getMixProducts($payload,$where){
        $this->db->select('mix_products.*,products.productCode,products.product_name,product_type.productTypeId,product_type.productType,unit.unitid,unit.unit,unit.abbreviations');
        $this->db->from('mix_products');
        $this->db->join('products', 'products.productid = mix_products.productid','left');
        $this->db->join('product_type', 'product_type.productTypeId = products.productTypeId','left');
        $this->db->join('unit', 'mix_products.unit = unit.unitid','left');
        $this->db->where($where);
        // $this->db->where_not_in('products.id', $notinids); // Add NOT IN condition
        $query = $this->db->get();
        return $query->result();
    }
    public function getProduct($where){
        $this->db->select('products.*,product_type.productType');
        $this->db->from('products');
        $this->db->join('product_type', 'product_type.productTypeId = products.productTypeId','left');
        $this->db->where($where);
        $query = $this->db->get();
        return $query->result();
    }
    public function getProductType($where = null){
        $this->db->select('product_type.*');
        $this->db->from('product_type');
        if($where != null){
            $this->db->where($where);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function addProductType($payload){
        $res = $this->db->insert('product_type',$payload);
        if($res){
            $where = array(
                'productTypeId' => $this->db->insert_id()
            );
            return $this->getProductType($where);
        }else{
            return 0;
        }
    }
    public function updateProductType($payload,$where){
        $this->db->where($where);
        $res = $this->db->update('product_type',$payload);

        if($res){
            return $this->getProductType($where);
        }else{
            return 0;
        }
    }
    public function addProduct($payload){
        // return $this->db->insert('products',$payload);
        return $this->db->set($payload)->get_compiled_insert('products');
        
    }
    public function addMixProduct($payload){
        // return $this->db->insert('products',$payload);
        return $this->db->set($payload)->get_compiled_insert('mix_products');
        
    }
    public function updateMixProduct($payload,$where){
        $this->db->where($where);
        return $this->db->set($payload)->get_compiled_update('mix_products');
        
    }
    public function updateProduct($payload,$where){
        $this->db->where($where);
        $res =  $this->db->update('products',$payload);
        if($res){
            return $this->getProduct($where);
        }else{
            return 0;
        }
    }
    public function addProductDimension($payload){
        return $this->db->set($payload)->get_compiled_insert('product_dimension');
    }
    public function getUsedProducts(){
        $this->db->select('used_product.*,product_type.productType,stores.storeName');
        $this->db->from('used_product');
        $this->db->join('products', 'products.productid = used_product.productid','left');
        $this->db->join('product_type', 'product_type.productTypeId = products.productTypeId','left');
        $this->db->join('suppliers', 'suppliers.supplierid = products.supplierid','left');
        $this->db->join('stores', 'stores.storeid = products.storeid','left');
        $query = $this->db->get();
        return $query->result();
    }
 }
?>