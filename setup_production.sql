-- =====================================================
-- PRODUCTION SETUP SCRIPT - PT. Tri Rio Putra
-- bbpasifik.com/tisbbp
-- =====================================================
-- HOW TO USE:
--   1. Login to phpMyAdmin on JetOrbit
--   2. Select your database (e.g. bbpasifi_dbtisbbp)
--   3. Click tab "SQL"
--   4. Paste this entire script and click "Go"
-- =====================================================

SET FOREIGN_KEY_CHECKS = 0;

-- =====================================================
-- 1. UPDATE COMPANY PROFILE
-- =====================================================
UPDATE `b_parameter` SET
    `company_name`     = 'PT. Tri Rio Putra',
    `company_address`  = 'Perumahan Panam View Blok B No.14 Jl. Ketitiran, Simpang Baru Kec. Tampan',
    `scompany_address` = 'Perumahan Panam View Blok B No.14 Jl. Ketitiran, Simpang Baru Kec. Tampan',
    `company_phone`    = '08116601319',
    `company_fax`      = '-',
    `invoice_email`    = 'pt.tririoputra@gmail.com',
    `invoice_city`     = 'Pekanbaru',
    `company_site`     = 'tririoputra.com',
    `invoice_pic`      = 'Afrizal'
WHERE `id_parameter` = '1';

-- =====================================================
-- 2. CLEAR TRANSACTION DATA (keep master data)
-- =====================================================

-- Shipping Transactions
TRUNCATE TABLE `b_ap_transaction`;
TRUNCATE TABLE `b_ap_transaction_container`;
TRUNCATE TABLE `b_ap_transaction_invoice`;
TRUNCATE TABLE `b_ap_transaction_vendor`;
TRUNCATE TABLE `b_ap_transaction_other`;
TRUNCATE TABLE `b_ap_transaction_cother`;
TRUNCATE TABLE `b_ap_vessel`;

-- AR Invoices
TRUNCATE TABLE `b_ar_invoices`;
TRUNCATE TABLE `b_ar_invoices_detail`;
TRUNCATE TABLE `b_ar_ba`;
TRUNCATE TABLE `b_ar_ba_detail`;
TRUNCATE TABLE `b_ar_files`;
TRUNCATE TABLE `b_ar_tax_number`;
TRUNCATE TABLE `b_ar_tax_number_detail`;

-- AP Invoices / Direct Pay
TRUNCATE TABLE `b_ap_dinvoice`;
TRUNCATE TABLE `b_ap_dinvoice_account`;
TRUNCATE TABLE `b_ap_dinvoice_doc`;
TRUNCATE TABLE `b_ap_dinvoice_term`;
TRUNCATE TABLE `b_ap_minvoice`;

-- Cash & Bank
TRUNCATE TABLE `b_cm_dppc`;
TRUNCATE TABLE `b_cm_dppc_detail`;
TRUNCATE TABLE `b_cm_receives`;
TRUNCATE TABLE `b_cm_receives_detail`;
TRUNCATE TABLE `b_cm_receive`;
TRUNCATE TABLE `b_cm_receive_detail`;
TRUNCATE TABLE `b_cm_cashbank`;
TRUNCATE TABLE `b_cm_cashreceive`;
TRUNCATE TABLE `b_cm_cashreceive_detail`;
TRUNCATE TABLE `b_cm_settlement`;
TRUNCATE TABLE `b_cm_payment_process`;
TRUNCATE TABLE `b_cm_payment_process_detail`;
TRUNCATE TABLE `b_cm_pettycash`;
TRUNCATE TABLE `b_cm_pettycash_detail`;
TRUNCATE TABLE `b_cm_pettycash_transaction`;
TRUNCATE TABLE `b_cm_pcreceive`;
TRUNCATE TABLE `b_cm_pcreceive_detail`;
TRUNCATE TABLE `b_cm_pcrequest`;
TRUNCATE TABLE `b_cm_pcsettlement`;

-- General Ledger Journals
TRUNCATE TABLE `b_gl_mgj`;
TRUNCATE TABLE `b_gl_dgj`;
TRUNCATE TABLE `b_gl_dgj_curr_detail`;
TRUNCATE TABLE `b_gl_endingbalance`;
TRUNCATE TABLE `b_gl_endingbalance_temp`;
TRUNCATE TABLE `b_gl_openingbalance`;
TRUNCATE TABLE `b_gl_unposted`;
TRUNCATE TABLE `b_gl_accrued`;
TRUNCATE TABLE `b_gl_reclass`;
TRUNCATE TABLE `b_gl_reval`;
TRUNCATE TABLE `b_gl_reval_temp`;

-- Advance / Budget Requests
TRUNCATE TABLE `b_adv_req`;
TRUNCATE TABLE `b_adv_req_det`;
TRUNCATE TABLE `b_bgt_req`;
TRUNCATE TABLE `b_bgt_req_det`;
TRUNCATE TABLE `b_bgt_mra`;
TRUNCATE TABLE `b_bgt_mrealisasi`;
TRUNCATE TABLE `b_bgt_mtransaction`;
TRUNCATE TABLE `b_bgt_mpatransaction`;

-- History & Temp
TRUNCATE TABLE `b_history`;
TRUNCATE TABLE `b_temp`;

-- Reset transaction auto-number counters
DELETE FROM `b_counter` WHERE `cheader` LIKE 'TS.%';
DELETE FROM `b_counter` WHERE `cheader` LIKE 'IV.%';
DELETE FROM `b_counter` WHERE `cheader` LIKE 'IN.%';
DELETE FROM `b_counter` WHERE `cheader` LIKE 'DP.%';
DELETE FROM `b_counter` WHERE `cheader` LIKE 'RV.%';
DELETE FROM `b_counter` WHERE `cheader` LIKE 'JV.%';
DELETE FROM `b_counter` WHERE `cheader` LIKE 'AP.%';
DELETE FROM `b_counter` WHERE `cheader` LIKE 'AR.%';

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- DONE! Company profile updated, transaction data cleared.
-- Master data (vendors, consignees, COA, users, cities)
-- has been kept intact.
-- =====================================================
