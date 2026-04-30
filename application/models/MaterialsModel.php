<?php
/**
 * Auth Model
 * Author: Adriene Carre Amigable
 * Date Created : 5/3/2020
 * Version: 0.0.1
 */
 class MaterialsModel extends CI_Model{
    public function getMaterials($payload){
        $this->db->select('materials.id,
        materials.materialid,
        materials.productid,
        materials.selling_price,
        materials.purchase_price,
        materials.quantity,
        materials.unitid,
        materials.supplierId,
        materials.dateCreated,
        materials.dateUpdated,
        materials.storeid,
        materials.size,
        materials.status,
        materials.isActive,
        materials.description,
        products.product_name,products.productCode,product_type.productType,products.productTypeId,products.image,suppliers.companyName,stores.storeName,unit.unit,unit.abbreviations');
        $this->db->from('materials');
        $this->db->join('products', 'materials.productid = products.productid','left');
        $this->db->join('product_type', 'product_type.productTypeId = products.productTypeId','left');
        $this->db->join('suppliers', 'suppliers.supplierid = materials.supplierid','left');
        $this->db->join('stores', 'stores.storeid = materials.storeid','left');
        $this->db->join('unit', 'unit.unitid = materials.unitid','left');
        $this->db->where($payload);
        $query = $this->db->get();
        return $query->result();
    }
    public function getPOSMaterials($where){

        $sql = "SELECT 
                m.id,
                m.materialid,
                m.productid,
                m.selling_price,
                m.purchase_price,
                m.quantity,
                m.unitid,
                m.supplierId,
                m.dateCreated,
                m.dateUpdated,
                m.storeid,
                m.size,
                m.status,
                m.isActive,
                m.description,
                products.productCode, 
                products.product_name, 
                product_type.productType, 
                products.productTypeId, 
                products.image, 
                suppliers.companyName, 
                stores.storeName, 
                unit.unit, 
                unit.abbreviations, 
                pd.length, 
                pd.width, 
                pd.thickness, 
                m.size, 
                COALESCE(SUM(CASE WHEN mcl.is_active = 1 THEN 
                    CASE 
                        WHEN mcl.converted_size IS NOT NULL AND mcl.converted_size <> 0 
                        THEN mcl.converted_quantity * mcl.converted_size 
                        ELSE mcl.converted_quantity 
                    END 
                ELSE 0 END), 0) AS used_total,
                COALESCE(CASE WHEN m.size IS NOT NULL THEN m.quantity * m.size ELSE m.quantity END, 0) 
                - (
                    COALESCE(SUM(CASE WHEN mcl.is_active = 1 THEN 
                        CASE WHEN mcl.converted_size IS NOT NULL AND mcl.converted_size <> 0 THEN mcl.converted_quantity * mcl.converted_size 
                        ELSE mcl.converted_quantity END 
                    ELSE 0 END), 0)
                ) AS total
            FROM 
                materials m 
            LEFT JOIN 
                unit ON unit.unitid = m.unitid 
            JOIN 
                products ON m.productid = products.productid 
            JOIN 
                product_type ON products.productTypeId = product_type.productTypeId 
            JOIN 
                suppliers ON m.supplierId = suppliers.supplierId 
            JOIN 
                stores ON m.storeid = stores.storeid 
            LEFT JOIN 
                material_conversion_logs mcl ON m.materialid = mcl.from_materialid 
            LEFT JOIN 
                product_dimension pd ON m.productid = pd.productid 
            WHERE 
                    m.isActive = 1";
                    
            if (!empty($where)) {
                $sql .= " AND " . implode(" AND ", $where);
            }
                    
           $sql .=" GROUP BY 
                m.materialid, 
                products.productTypeId, 
                stores.storeid 
            HAVING 
                total > 0;";
        return  $this->db->query($sql)->result();
    }
    public function addMaterial($payload){
        return $this->db->set($payload)->get_compiled_insert('materials');
    }
    public function updateMaterial($payload,$where){
        $this->db->where($where);
        $res =  $this->db->update('materials',$payload);
        if($res){
            return $this->getMaterials($where);
        }else{
            return 0;
        }
    }
    public function addConversionLogs($payload){
        return $this->db->set($payload)->get_compiled_insert('material_conversion_logs');
    }
 }
?>