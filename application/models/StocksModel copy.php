<?php
/**
 * Auth Model
 * Author: Adriene Carre Amigable
 * Date Created : 5/3/2020
 * Version: 0.0.1
 */
 class StocksModel extends CI_Model{
    /**
     * This will authenticate the user
     * @param array payload 
    */
    public function getStocks($payload){
        
        $this->db->select('stocks.*,products.product_name,product_type.productType,products.productTypeId,products.image,suppliers.companyName,stores.storeName,unit.unit,unit.abbreviations');
        $this->db->from('stocks');
        $this->db->join('products', 'stocks.productid = products.productid','left');
        $this->db->join('product_type', 'product_type.productTypeId = products.productTypeId','left');
        $this->db->join('suppliers', 'suppliers.supplierid = stocks.supplierid','left');
        $this->db->join('stores', 'stores.storeid = stocks.storeid','left');
        $this->db->join('unit', 'unit.unitid = stocks.unitid','left');
        $this->db->where($payload);
        $query = $this->db->get();
        return $query->result();
    }
    public function getStockUnit($payload){
        
        $this->db->select('unit.*');
        $this->db->from('unit');
        $this->db->where($payload);
        $query = $this->db->get();
        return $query->result();
    }
    
    public function addStocks($payload){
        return $this->db->set($payload)->get_compiled_insert('stocks');
    }
    public function addStocksPrice($payload){
        return $this->db->set($payload)->get_compiled_insert('stock_price');
    }
    // public function getPOSStocks($payload){

    //     $sql = "SELECT  
    //                 s.*, 
    //                 products.product_name, 
    //                 product_type.productType, 
    //                 products.productTypeId, 
    //                 products.image, 
    //                 suppliers.companyName, 
    //                 stores.storeName, 
    //                 stock_price.unit,
    //                 stock_price.selling_price,
    //                 stock_price.quantity,
    //                 COALESCE(SUM(CASE WHEN used_stocks.isActive = 1 THEN used_stocks.quantity ELSE 0 END), 0) AS used_quantity,
    //                 COALESCE(s.quantity, 0) - COALESCE(SUM(CASE WHEN used_stocks.isActive = 1 THEN used_stocks.quantity ELSE 0 END), 0) AS total
    //             FROM stock_price
    //             LEFT JOIN stocks s ON stock_price.stockid = s.stockid
    //             LEFT JOIN used_stocks ON s.stockid = used_stocks.stockid
    //             JOIN products ON s.productid = products.productid
    //             JOIN product_type ON products.productTypeId = product_type.productTypeId
    //             JOIN suppliers ON s.supplierId = suppliers.supplierId
    //             JOIN stores ON s.storeid = stores.storeid
    //             WHERE s.isActive = 1
    //             AND s.dateCreated = (
    //                 SELECT MIN(st.dateCreated)
    //                 FROM stocks st
    //                 LEFT JOIN stock_price sp ON stock_price.stockid = st.stockid
    //                 LEFT JOIN used_stocks us ON st.stockid = sp.stockid
    //                 WHERE st.productid = s.productid
    //                 GROUP BY st.stockid, st.productid
    //                 HAVING COALESCE(SUM(st.quantity), 0) - COALESCE(SUM(us.quantity), 0) > 0
    //                 ORDER BY st.dateCreated ASC
    //                 LIMIT 1
    //             ) 
    //             GROUP BY s.stockid, products.product_name, product_type.productType, products.productTypeId, products.image, suppliers.companyName, stores.storeName, stock_price.unit, stock_price.selling_price, stock_price.stock_price
    //             HAVING total > 0";
    //     return  $this->db->query($sql)->result();
    // }
    public function getPOSStocks($payload){

        $sql = "SELECT  sp.stock_price_id,
                    sp.unit,
                    sp.selling_price,
                    sp.quantity,
                    s.stockid, 
                    s.productid,
                    s.status,
                    products.product_name, 
                    product_type.productType, 
                    products.productTypeId, 
                    products.image,
                    unit.unit,
                    unit.abbreviations,
                    suppliers.companyName, 
                    stores.storeName, 
                    COALESCE(SUM(CASE WHEN used_stocks.isActive = 1 AND used_stocks.stock_price_id = sp.stock_price_id THEN used_stocks.quantity ELSE 0 END), 0) AS used_quantity,
                    COALESCE(sp.quantity, 0) - COALESCE(SUM(CASE WHEN used_stocks.isActive = 1 AND used_stocks.stock_price_id = sp.stock_price_id THEN used_stocks.quantity ELSE 0 END), 0) AS total
                FROM stock_price as sp
                LEFT JOIN stocks s ON sp.stockid = s.stockid
                LEFT JOIN used_stocks ON sp.stock_price_id = used_stocks.stock_price_id
                JOIN suppliers ON s.supplierId = suppliers.supplierId
                JOIN stores ON s.storeid = stores.storeid
                JOIN products ON s.productid = products.productid
                JOIN product_type ON products.productTypeId = product_type.productTypeId
                JOIN unit ON sp.unit = unit.unitid 
                WHERE s.isActive = 1 
                AND s.dateCreated = (
                    SELECT MIN(st.dateCreated)
                    FROM stocks st
                    WHERE st.productid = s.productid AND LOWER(st.status) = 'active'
                    GROUP BY st.stockid, st.productid
                    ORDER BY st.dateCreated ASC
                    LIMIT 1
                ) 
                GROUP BY sp.stock_price_id
                HAVING total > 0";
        return  $this->db->query($sql)->result();
    }
    public function updateStock($payload,$where){
        $this->db->where($where);
        $res =  $this->db->update('stocks',$payload);
        if($res){
            return $this->getStocks($where);
        }else{
            return 0;
        }
    }
    public function getUsedStocks(){
        $this->db->select('used_stocks.*,product_type.productType,stores.storeName');
        $this->db->from('used_stocks');
        $this->db->join('stocks', 'stocks.stockid = used_stocks.stockid','left');
        $this->db->join('products', 'stocks.productid = products.productid','left');
        $this->db->join('product_type', 'product_type.productTypeId = products.productTypeId','left');
        $this->db->join('suppliers', 'suppliers.supplierid = stocks.supplierid','left');
        $this->db->join('stores', 'stores.storeid = stocks.storeid','left');
        $this->db->where(array(
            'used_stocks.isActive' => 1,
        ));
        
        $query = $this->db->get();
        return $query->result();
    }
    
 }
?>