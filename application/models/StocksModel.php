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
        
        $this->db->select('stocks.id,
        stocks.stockid,
        stocks.productid,
        stocks.selling_price,
        stocks.purchase_price,
        stocks.quantity,
        stocks.unitid,
        stocks.supplierId,
        stocks.dateCreated,
        stocks.dateUpdated,
        stocks.storeid,
        stocks.description,
        stocks.manufacturedDate,
        stocks.expirationDate,
        stocks.status,
        stocks.isActive,
        products.product_name,products.productCode,product_type.productType,products.productTypeId,products.image,suppliers.companyName,stores.storeName,unit.unit,unit.abbreviations');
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
    public function getStocksConversion($payload){
          $this->db->select("*");
          $this->db->from('conversion_item');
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
    public function addStocksConversion($payload){
        return $this->db->set($payload)->get_compiled_insert('conversion_item');
    }
    public function addStocksPrice($payload){
        return $this->db->set($payload)->get_compiled_insert('stocks');
    }
    public function addConversionLogs($payload){
        return $this->db->set($payload)->get_compiled_insert('stock_conversion_logs');
    }
    public function addMixConversionLogs($payload){
        return $this->db->set($payload)->get_compiled_insert('mix_product_conversion_logs');
    }
    public function addStocksDimension($payload){
        return $this->db->set($payload)->get_compiled_insert('stock_dimension');
    }
    
    public function getPOSStocksConversion(){
        $sql = "SELECT ci.id as conversionid,
                        ci.stockid,   
                        ci.unitid,
                        ci.conversion,
                        ci.conversion_product,
                        ci.conversion_price,
                        ci.created_at,
                        ci.is_active,
                        products.productCode,
                        products.product_name, 
                        product_type.productType, 
                        products.productTypeId, 
                        products.image, 
                        suppliers.companyName, 
                        stores.storeName, 
                        unit.unit,
                        unit.abbreviations,
                        stock_unit.unit as stock_unit,
                        stock_unit.abbreviations as stock_unit_abbreviations,
                        stock_product.product_name AS stock_product_name,
                        stock_product_type.productType AS stock_product_code, 
                        s.selling_price,
                        COALESCE(SUM(CASE WHEN used_stocks.isActive = 1 THEN used_stocks.quantity ELSE 0 END), 0) AS used_quantity,
                        COALESCE(s.quantity, 0) - COALESCE(SUM(CASE WHEN used_stocks.isActive = 1 THEN used_stocks.quantity ELSE 0 END), 0) AS total
                        FROM conversion_item ci
                        LEFT JOIN stocks s ON s.stockid = ci.stockid
                        LEFT JOIN used_stocks ON s.stockid  = used_stocks.stockid
                        LEFT JOIN unit ON unit.unitid = ci.unitid
                        JOIN products ON ci.conversion_product = products.productid
                        JOIN product_type ON products.productTypeId = product_type.productTypeId
                        JOIN suppliers ON s.supplierId = suppliers.supplierId
                        JOIN stores ON s.storeid = stores.storeid
                        LEFT JOIN unit AS stock_unit ON stock_unit.unitid = s.unitid
                        LEFT JOIN products AS stock_product ON s.productid = stock_product.productid 
                        LEFT JOIN product_type AS stock_product_type ON stock_product.productTypeId = product_type.productTypeId
                        WHERE s.isActive = 1 AND ci.is_active = 1";
            return  $this->db->query($sql)->result();
    }
    // public function getPOSStocks($payload){

    //     $sql = "SELECT 
    //             s.productid, 
    //             s.selling_price, 
    //             s.unitid, 
    //             SUM(s.quantity) AS total_quantity,  -- Sum of quantities
    //             SUM(s.purchase_price) AS total_purchase_price,  -- Sum of purchase prices
    //             s.supplierId, 
    //             MIN(s.dateCreated) AS first_date_created,  -- Get the first creation date
    //             MAX(s.dateUpdated) AS last_date_updated,    -- Get the last updated date
    //             s.storeid, 
    //             s.expirationDate, 
    //             MAX(s.status) AS status,                   -- Get the latest status
    //             MAX(s.isActive) AS isActive,               -- Get the active status
    //             products.productCode, 
    //             products.product_name, 
    //             product_type.productType, 
    //             products.productTypeId, 
    //             products.image, 
    //             suppliers.companyName, 
    //             stores.storeName, 
    //             unit.unit, 
    //             unit.abbreviations, 
    //             pd.length, 
    //             pd.width, 
    //             pd.thickness, 
    //             sd.size, 
    //             COALESCE(SUM(CASE WHEN used_stocks.isActive = 1 THEN used_stocks.quantity ELSE 0 END), 0) AS used_quantity, 
    //             SUM(COALESCE(CASE WHEN sd.size IS NOT NULL THEN s.quantity * sd.size ELSE s.quantity END, 0)) - (
    //                 COALESCE(SUM(CASE WHEN used_stocks.isActive = 1 THEN used_stocks.quantity ELSE 0 END), 0) + 
    //                 COALESCE(SUM(CASE WHEN cl.is_active = 1 THEN 
    //                     CASE WHEN cl.converted_size IS NOT NULL AND cl.converted_size <> 0 THEN cl.converted_quantity * cl.converted_size 
    //                     ELSE cl.converted_quantity END 
    //                 ELSE 0 END), 0)
    //             ) AS total, 
    //             CASE WHEN ci.stockid IS NOT NULL THEN TRUE ELSE FALSE END AS has_conversion_item, 
    //             CASE WHEN sd.stockid IS NOT NULL THEN TRUE ELSE FALSE END AS hasDimension, 
    //             CASE WHEN LOWER(unit.unit) = 'board foot' THEN TRUE ELSE FALSE END AS isConvertable 
    //         FROM 
    //             stocks s 
    //         LEFT JOIN 
    //             used_stocks ON s.stockid = used_stocks.stockid 
    //         LEFT JOIN 
    //             unit ON unit.unitid = s.unitid 
    //         JOIN 
    //             products ON s.productid = products.productid 
    //         JOIN 
    //             product_type ON products.productTypeId = product_type.productTypeId 
    //         JOIN 
    //             suppliers ON s.supplierId = suppliers.supplierId 
    //         JOIN 
    //             stores ON s.storeid = stores.storeid 
    //         LEFT JOIN 
    //             conversion_item ci ON s.stockid = ci.stockid 
    //         LEFT JOIN 
    //             stock_conversion_logs cl ON s.stockid = cl.from_stockid 
    //         LEFT JOIN 
    //             stock_dimension sd ON s.stockid = sd.stockid 
    //         LEFT JOIN 
    //             product_dimension pd ON s.productid = pd.productid 
    //         WHERE 
    //             s.isActive = 1 
    //         GROUP BY 
    //             s.productid, 
    //             s.selling_price, 
    //             s.unitid, 
    //             s.storeid,  -- Group by storeid to sum across the same store
    //             sd.size  -- If size affects totals, keep this
    //         HAVING 
    //             total > 0;";
    //     return  $this->db->query($sql)->result();
    // }
    public function getPOSStocks($where){

        

        $sql = "SELECT 
            MAX(s.id) AS id, 
            s.stockid,
            s.productid, 
            MAX(s.selling_price) AS selling_price, 
            MAX(s.purchase_price) AS purchase_price, 
            SUM(s.total_quantity) AS total_quantity, 
            s.unitid, 
            s.supplierId, 
            s.dateCreated, 
            s.dateUpdated, 
            s.storeid, 
            s.expirationDate, 
            s.status, 
            s.description, 
            s.isActive, 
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
            sd.size, 
            COALESCE(SUM(ut.total_used_quantity), 0) AS used_quantity,
            COALESCE(SUM(s.total_quantity), 0) - COALESCE(SUM(ut.total_used_quantity), 0) AS total,
            CASE WHEN ci.stockid IS NOT NULL THEN TRUE ELSE FALSE END AS has_conversion_item, 
            CASE WHEN sd.stockid IS NOT NULL THEN TRUE ELSE FALSE END AS hasDimension, 
            CASE WHEN LOWER(unit.unit) = 'board foot' THEN TRUE ELSE FALSE END AS isConvertable 
        FROM 
            (SELECT 
                s.id, 
                s.stockid, 
                s.productid, 
                MAX(s.selling_price) AS selling_price, 
                MAX(s.purchase_price) AS purchase_price, 
                SUM(s.quantity) AS total_quantity,
                s.unitid, 
                s.supplierId, 
                s.dateCreated, 
                s.dateUpdated, 
                s.storeid, 
                s.expirationDate, 
                s.status, 
                s.description, 
                s.isActive
            FROM stocks s
            GROUP BY s.productid, s.unitid, s.storeid
            ) AS s
        LEFT JOIN 
            (SELECT 
                s.productid,
                s.unitid,
                s.stockid,
                SUM(CASE WHEN u.isActive = 1 THEN u.quantity ELSE 0 END) AS total_used_quantity
            FROM used_stocks u
            JOIN stocks s ON u.stockid = s.stockid
            WHERE u.stockid IS NOT NULL
            GROUP BY s.productid, s.unitid, s.stockid
            ) AS ut ON s.productid = ut.productid AND s.unitid = ut.unitid
        LEFT JOIN 
            unit ON unit.unitid = s.unitid 
        JOIN 
            products ON s.productid = products.productid 
        JOIN 
            product_type ON products.productTypeId = product_type.productTypeId 
        JOIN 
            suppliers ON s.supplierId = suppliers.supplierId 
        JOIN 
            stores ON s.storeid = stores.storeid 
        LEFT JOIN 
            conversion_item ci ON s.stockid = ci.stockid 
        LEFT JOIN 
            stock_conversion_logs cl ON s.stockid = cl.from_stockid 
        LEFT JOIN 
            mix_product_conversion_logs mcl ON s.stockid = mcl.from_stockid 
        LEFT JOIN 
            stock_dimension sd ON s.stockid = sd.stockid 
        LEFT JOIN 
            product_dimension pd ON s.productid = pd.productid 
        WHERE 
            s.isActive = 1";

if (!empty($where)) {
    $sql .= " AND " . implode(" AND ", $where);
}

$sql .= " GROUP BY 
            s.productid, s.unitid, s.storeid, s.stockid
          HAVING 
            total > 0;";


        return  $this->db->query($sql)->result();
    }
    public function getStocksPerId($where){

        $sql = "SELECT 
                s.id, 
                s.stockid, 
                s.productid, 
                s.selling_price, 
                s.purchase_price, 
                s.quantity, 
                s.unitid, 
                s.supplierId, 
                s.dateCreated, 
                s.dateUpdated, 
                s.storeid, 
                s.expirationDate, 
                s.manufacturedDate, 
                s.status, 
                s.isActive, 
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
                sd.size, 
                COALESCE(SUM(CASE WHEN used_stocks.isActive = 1 THEN used_stocks.quantity ELSE 0 END), 0) + COALESCE(SUM(CASE WHEN cl.is_active = 1 THEN cl.converted_quantity ELSE 0 END), 0) AS used_quantity, 
                COALESCE(CASE WHEN sd.size IS NOT NULL THEN s.quantity * sd.size ELSE s.quantity END, 0) - (
                    COALESCE(SUM(CASE WHEN used_stocks.isActive = 1 THEN used_stocks.quantity ELSE 0 END), 0) + 
                    COALESCE(SUM(CASE WHEN cl.is_active = 1 THEN 
                        CASE WHEN cl.converted_size IS NOT NULL AND cl.converted_size <> 0 THEN cl.converted_quantity * cl.converted_size 
                        ELSE cl.converted_quantity END 
                    ELSE 0 END), 0) + 
                    COALESCE(SUM(CASE WHEN mcl.is_active = 1 THEN 
                        CASE WHEN mcl.converted_size IS NOT NULL AND cl.converted_size <> 0 THEN mcl.converted_quantity * mcl.converted_size 
                        ELSE mcl.converted_quantity END 
                    ELSE 0 END), 0)
                ) AS total, 
                CASE WHEN ci.stockid IS NOT NULL THEN TRUE ELSE FALSE END AS has_conversion_item, 
                CASE WHEN sd.stockid IS NOT NULL THEN TRUE ELSE FALSE END AS hasDimension, 
                CASE WHEN LOWER(unit.unit) = 'board foot' THEN TRUE ELSE FALSE END AS isConvertable 
            FROM 
                stocks s 
            LEFT JOIN 
                used_stocks ON s.stockid = used_stocks.stockid 
            LEFT JOIN 
                unit ON unit.unitid = s.unitid 
            JOIN 
                products ON s.productid = products.productid 
            JOIN 
                product_type ON products.productTypeId = product_type.productTypeId 
            JOIN 
                suppliers ON s.supplierId = suppliers.supplierId 
            JOIN 
                stores ON s.storeid = stores.storeid 
            LEFT JOIN 
                conversion_item ci ON s.stockid = ci.stockid 
            LEFT JOIN 
                stock_conversion_logs cl ON s.stockid = cl.from_stockid 
            LEFT JOIN 
                mix_product_conversion_logs mcl ON s.stockid = mcl.from_stockid 
            LEFT JOIN 
                stock_dimension sd ON s.stockid = sd.stockid 
            LEFT JOIN 
                product_dimension pd ON s.productid = pd.productid 
            WHERE 
                    s.isActive = 1";
            
            if (!empty($where)) {
                $sql .= " AND " . implode(" AND ", $where); // Join conditions with AND
            }

            $sql .= "   GROUP BY 
                s.stockid, 
                products.productTypeId, 
                stores.storeid 
            HAVING 
                total > 0;";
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

    public function getUnit($unitid= null){
        $sql = "SELECT * FROM unit WHERE 1";

        if($unitid != null || !empty($unitid)){
            $sql .=" AND unit.unitid  = '$unitid'";
        }
        return  $this->db->query($sql)->result();
    }   
    
 }
?>