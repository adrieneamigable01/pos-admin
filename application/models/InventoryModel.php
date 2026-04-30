<?php
/**
 * Auth Model
 * Author: Adriene Carre Amigable
 * Date Created : 5/3/2020
 * Version: 0.0.1
 */
 class InventoryModel extends CI_Model{
    /**
     * This will authenticate the user
     * @param array payload 
    */
    public function getInventory($where){

        // $sql ="SELECT 
        //         stores.storeName,
        //         product_type.productTypeId,
        //         product_type.productType,
        //         p.product_name,
        //         p.restock_quantity,
        //         p.productid,
        //         u.unit,
        //         u.abbreviations,
        //         COALESCE(SUM(s.total_quantity), 0) AS quantity,
        //         (
        //             COALESCE(SUM(ut.total_used_quantity), 0) +
        //             COALESCE(SUM(CASE WHEN cl.is_active = 1 THEN cl.converted_quantity ELSE 0 END), 0) +
        //             COALESCE(SUM(CASE WHEN mcl.is_active = 1 THEN mcl.converted_quantity ELSE 0 END), 0)
        //         )  AS used_quantity,
        //         COALESCE(SUM(s.total_quantity), 0) - (
        //             COALESCE(SUM(ut.total_used_quantity), 0) +
        //             COALESCE(SUM(CASE WHEN cl.is_active = 1 THEN cl.converted_quantity ELSE 0 END), 0) +
        //             COALESCE(SUM(CASE WHEN mcl.is_active = 1 THEN mcl.converted_quantity ELSE 0 END), 0)
        //         ) AS total
        //     FROM 
        //         (SELECT 
        //             stockid,
        //             productid,
        //             unitid,
        //             storeid,
        //             SUM(quantity) AS total_quantity
        //         FROM stocks
        //         GROUP BY stockid, productid, unitid, storeid
        //         ) AS s
        //     LEFT JOIN 
        //         (SELECT 
        //             s.productid,
        //             s.unitid,
        //             s.stockid,
        //             SUM(CASE WHEN u.isActive = 1 THEN u.quantity ELSE 0 END) AS total_used_quantity
        //         FROM used_stocks u
        //         JOIN stocks s ON u.stockid = s.stockid
        //         WHERE u.stockid IS NOT NULL  -- Filtering based on stockid
        //         GROUP BY s.productid, s.unitid, s.stockid
        //         ) AS ut
        //     ON s.productid = ut.productid
        //     AND s.unitid = ut.unitid
        //     AND s.stockid = ut.stockid
        //     LEFT JOIN products p
        //         ON p.productid = s.productid
        //     LEFT JOIN unit u
        //         ON u.unitid = s.unitid
        //     LEFT JOIN stores 
        //         ON stores.storeid = s.storeid
        //     LEFT JOIN product_type 
        //         ON product_type.productTypeId = p.productTypeId
        //     LEFT JOIN stock_conversion_logs cl ON s.stockid = cl.from_stockid
        //     LEFT JOIN mix_product_conversion_logs mcl ON s.stockid = mcl.from_stockid
        //     GROUP BY 
        //         p.productid,
        //         p.product_name,
        //         u.unit";
        // if (!empty($where)) {
        //     $conditions = [];

        //     foreach ($where as $key => $value) {
        //         if (is_numeric($value)) {
        //             $conditions[] = "$key = $value";
        //         } else {
        //             $conditions[] = "$key = '" . $this->db->escape_str($value) . "'";
        //         }
        //     }

        //     $sql .= " WHERE " . implode(" AND ", $conditions);
        // }
        // return  $this->db->query($sql)->result();

        $sql ="SELECT 
            stores.storeName,
            product_type.productTypeId,
            product_type.productType,
            p.product_name,
            p.restock_quantity,
            p.productid,
            u.unit,
            u.abbreviations,
            COALESCE(SUM(s.total_quantity), 0) AS quantity,
            (
                COALESCE(SUM(ut.total_used_quantity), 0) +
                COALESCE(SUM(CASE WHEN cl.is_active = 1 THEN cl.converted_quantity ELSE 0 END), 0) +
                COALESCE(SUM(CASE WHEN mcl.is_active = 1 THEN mcl.converted_quantity ELSE 0 END), 0)
            ) AS used_quantity,
            COALESCE(SUM(s.total_quantity), 0) - (
                COALESCE(SUM(ut.total_used_quantity), 0) +
                COALESCE(SUM(CASE WHEN cl.is_active = 1 THEN cl.converted_quantity ELSE 0 END), 0) +
                COALESCE(SUM(CASE WHEN mcl.is_active = 1 THEN mcl.converted_quantity ELSE 0 END), 0)
            ) AS total
        FROM 
            (SELECT 
                stockid,
                productid,
                unitid,
                storeid,
                isActive,
                SUM(quantity) AS total_quantity
            FROM stocks
            GROUP BY stockid, productid, unitid, storeid, isActive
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
            ) AS ut
        ON s.productid = ut.productid
        AND s.unitid = ut.unitid
        AND s.stockid = ut.stockid

        LEFT JOIN products p ON p.productid = s.productid
        LEFT JOIN unit u ON u.unitid = s.unitid
        LEFT JOIN stores ON stores.storeid = s.storeid
        LEFT JOIN product_type ON product_type.productTypeId = p.productTypeId
        LEFT JOIN stock_conversion_logs cl ON s.stockid = cl.from_stockid
        LEFT JOIN mix_product_conversion_logs mcl ON s.stockid = mcl.from_stockid
        "; // continue joins

        // ✅ ADD WHERE HERE
        if (!empty($where)) {
            $conditions = [];

            foreach ($where as $key => $value) {
                if (is_numeric($value)) {
                    $conditions[] = "$key = $value";
                } else {
                    $conditions[] = "$key = '" . $this->db->escape_str($value) . "'";
                }
            }

            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        // ✅ GROUP BY AFTER WHERE
        $sql .= " GROUP BY 
            p.productid,
            p.product_name,
            u.unit";

        return $this->db->query($sql)->result();
    }
    public function getInventoryProductBelowLimit($where){
        $sql = 'SELECT
                    product_type.productType,
                    stores.storeName,
                    products.*,
                    CASE WHEN used_product.quantity != "" THEN used_product.quantity ELSE 0 END AS used_quantity,
                    CASE WHEN used_product.quantity != "" THEN  products.quantity - used_product.quantity ELSE products.quantity END AS total
                FROM products
                LEFT JOIN product_type ON product_type.productTypeId = products.productTypeId
                LEFT JOIN stores ON stores.storeid = products.storeid
                LEFT JOIN used_product ON used_product.productId = products.productId';
        return  $this->db->query($sql)->result();
    }
    public function getInventoryItems($productId){
        $sql = "SELECT
            product_type.productType,
            stores.storeName,
            products.productTypeId,
            products.dateCreated,
            SUM(products.quantity) as total,
            1 as type
        FROM
            products
        LEFT JOIN product_type ON product_type.productTypeId = products.productTypeId
        LEFT JOIN stores ON stores.storeid = products.storeid
        WHERE products.productTypeId = $productId
        GROUP BY
            products.productTypeId
        UNION
        SELECT
            product_type.productType,
            stores.storeName,
            products.productTypeId,
            used_product.dateCreated,
            SUM(used_product.quantity) as total,
            0 as type
        FROM
            used_product
        LEFT JOIN products ON products.productId = used_product.productId
        LEFT JOIN product_type ON product_type.productTypeId = products.productTypeId
        LEFT JOIN stores ON stores.storeid = products.storeid
        WHERE products.productTypeId = $productId
        GROUP BY
            products.productTypeId";
        return  $this->db->query($sql)->result();
    }
 }
?>