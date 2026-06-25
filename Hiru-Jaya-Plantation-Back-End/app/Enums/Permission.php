<?php

namespace App\Enums;

enum Permission: string
{
    // Admin - Users
    case VIEW_USERS = 'hr-admin-users-view_user';
    case CREATE_USERS = 'hr-admin-users-create_user';
    case EDIT_USERS = 'hr-admin-users-edit_user';
    case DELETE_USERS = 'hr-admin-users-delete_user';
    case APPROVE_USERS = 'hr-admin-users-approve_user';
    case REJECT_USERS = 'hr-admin-users-reject_user';

    // Sales Persons
    case VIEW_SALES_PERSONS = 'hr-admin-sales_persons-view_sales_person';
    case CREATE_SALES_PERSONS = 'hr-admin-sales_persons-create_sales_person';
    case EDIT_SALES_PERSONS = 'hr-admin-sales_persons-edit_sales_person';
    case DELETE_SALES_PERSONS = 'hr-admin-sales_persons-delete_sales_person';

    // Admin - Roles
    case VIEW_ROLES = 'hr-admin-roles-view_role';
    case CREATE_ROLES = 'hr-admin-roles-create_role';
    case EDIT_ROLES = 'hr-admin-roles-edit_role';
    case DELETE_ROLES = 'hr-admin-roles-delete_role';

    // Admin - Permissions
    case VIEW_PERMISSIONS = 'admin-permissions-view_permission';
    case CREATE_PERMISSIONS = 'admin-permissions-create_permission';
    case EDIT_PERMISSIONS = 'admin-permissions-edit_permission';
    case DELETE_PERMISSIONS = 'admin-permissions-delete_permission';

    // Admin - Branches
    case VIEW_BRANCHES = 'admin-branches-view_branch';
    case CREATE_BRANCHES = 'admin-branches-create_branch';
    case EDIT_BRANCHES = 'admin-branches-edit_branch';
    case DELETE_BRANCHES = 'admin-branches-delete_branch';

    // Admin - Bank
    case VIEW_BANKS = 'admin-bank-view_bank';
    case CREATE_BANKS = 'admin-bank-create_bank';
    case EDIT_BANKS = 'admin-bank-edit_bank';
    case DELETE_BANKS = 'admin-bank-delete_bank';

    // Admin - Bank Branch
    case VIEW_BANK_BRANCHES = 'admin-bank_branch-view_bank_branch';
    case CREATE_BANK_BRANCHES = 'admin-bank_branch-create_bank_branch';
    case EDIT_BANK_BRANCHES = 'admin-bank_branch-edit_bank_branch';
    case DELETE_BANK_BRANCHES = 'admin-bank_branch-delete_bank_branch';

    // Admin - Bank Accounts
    case VIEW_BANK_ACCOUNTS = 'admin-bank_accounts-view_bank_account';
    case CREATE_BANK_ACCOUNTS = 'admin-bank_accounts-create_bank_account';
    case EDIT_BANK_ACCOUNTS = 'admin-bank_accounts-edit_bank_account';
    case DELETE_BANK_ACCOUNTS = 'admin-bank_accounts-delete_bank_account';

    // Admin - Provinces
    case ADMIN_PROVINCES_VIEW_PROVINCES = 'admin-provinces-view_provinces';
    case ADMIN_PROVINCES_CREATE_PROVINCES = 'admin-provinces-create_provinces';
    case ADMIN_PROVINCES_EDIT_PROVINCES = 'admin-provinces-edit_provinces';
    case ADMIN_PROVINCES_DELETE_PROVINCES = 'admin-provinces-delete_provinces';

    // Admin - Districts
    case ADMIN_DISTRICTS_VIEW_DISTRICTS = 'admin-districts-view_districts';
    case ADMIN_DISTRICTS_CREATE_DISTRICTS = 'admin-districts-create_districts';
    case ADMIN_DISTRICTS_EDIT_DISTRICTS = 'admin-districts-edit_districts';
    case ADMIN_DISTRICTS_DELETE_DISTRICTS = 'admin-districts-delete_districts';

    // Admin - Relationships
    case ADMIN_RELATIONSHIPS_VIEW_RELATIONSHIPS = 'admin-relationships-view_relationships';
    case ADMIN_RELATIONSHIPS_CREATE_RELATIONSHIPS = 'admin-relationships-create_relationships';
    case ADMIN_RELATIONSHIPS_EDIT_RELATIONSHIPS = 'admin-relationships-edit_relationships';
    case ADMIN_RELATIONSHIPS_DELETE_RELATIONSHIPS = 'admin-relationships-delete_relationships';

    //Admin -GNDs
    case VIEW_GNDS = 'admin-gnds-view_gnd';
    case CREATE_GNDS = 'admin-gnds-create_gnd';
    case EDIT_GNDS = 'admin-gnds-edit_gnd';
    case DELETE_GNDS = 'admin-gnds-delete_gnd';

    //Admin - Hierarchyies
    case VIEW_HIERARCHIES = 'admin-hierarchical_positions-view_hierarchical_position';
    case CREATE_HIERARCHIES = 'admin-hierarchical_positions-create_hierarchical_position';
    case EDIT_HIERARCHIES = 'admin-hierarchical_positions-edit_hierarchical_position';
    case DELETE_HIERARCHIES = 'admin-hierarchical_positions-delete_hierarchical_position';

    //Admin - Commission Rates
    case VIEW_COMMISSION_RATES = 'admin-commision_rates-view_commision_rate';
    case CREATE_COMMISSION_RATES = 'admin-commision_rates-create_commision_rate';
    case EDIT_COMMISSION_RATES = 'admin-commision_rates-edit_commision_rate';
    case DELETE_COMMISSION_RATES = 'admin-commision_rates-delete_commision_rate';

    //Admin - Plant States
    case VIEW_PLANT_STATES = 'admin-plant_states-view_plant_state';
    case CREATE_PLANT_STATES = 'admin-plant_states-create_plant_state';
    case EDIT_PLANT_STATES = 'admin-plant_states-edit_plant_state';
    case DELETE_PLANT_STATES = 'admin-plant_states-delete_plant_state';

    //Admin - Trees
    case VIEW_TREES = 'admin-trees-view_tree';
    case CREATE_TREES = 'admin-trees-create_tree';
    case EDIT_TREES = 'admin-trees-edit_tree';
    case DELETE_TREES = 'admin-trees-delete_tree';

    //Admin - Plant Plans

    case VIEW_PLANT_PLANS = 'admin-plant_plans-view_plant_plans';
    case CREATE_PLANT_PLANS = 'admin-plant_plans-create_plant_plans';
    case EDIT_PLANT_PLANS = 'admin-plant_plans-edit_plant_plans';
    case DELETE_PLANT_PLANS = 'admin-plant_plans-delete_plant_plans';

    // Customers
    case VIEW_CUSTOMERS = 'customers-customer-view_customer';
    case CREATE_CUSTOMERS = 'customers-customer-create_customer';
    case EDIT_CUSTOMERS = 'customers-customer-edit_customer';
    case DELETE_CUSTOMERS = 'customers-customer-delete_customer';

    // Plant Purchases
    case VIEW_PLANT_PURCHASES = 'plant_purchases-plant_purchases-view_plant_purchase';
    case CREATE_PLANT_PURCHASES = 'plant_purchases-plant_purchases-create_plant_purchase';
    case EDIT_PLANT_PURCHASES = 'plant_purchases-plant_purchases-edit_plant_purchase';
    case DELETE_PLANT_PURCHASES = 'plant_purchases-plant_purchases-delete_plant_purchase';

    // Plant Buybacks
    case VIEW_PLANT_BUYBACKS = 'plant_buybacks-plant_buybacks-view_plant_buyback';
    case CREATE_PLANT_BUYBACKS = 'plant_buybacks-plant_buybacks-create_plant_buyback';
    case EDIT_PLANT_BUYBACKS = 'plant_buybacks-plant_buybacks-edit_plant_buyback';
    case DELETE_PLANT_BUYBACKS = 'plant_buybacks-plant_buybacks-delete_plant_buyback';

    // Commissions
    case VIEW_COMMISSIONS = 'commissions-commissions-view_commission';
    case CREATE_COMMISSIONS = 'commissions-commissions-create_commission';
    case EDIT_COMMISSIONS = 'commissions-commissions-edit_commission';
    case DELETE_COMMISSIONS = 'commissions-commissions-delete_commission';

    // Reports
    case VIEW_REPORTS = 'reports-view_report';

    // Installment Collections
    case INSTALLMENT_COLLECTIONS_VIEW = 'installment_collections-view';
    case INSTALLMENT_COLLECTIONS_EDIT = 'installment_collections-edit';
    case INSTALLMENT_COLLECTIONS_DELETE = 'installment_collections-delete';

    // Cashier
    case CASHIER_CASH_REGISTER_VIEW = 'cashier-cash_register-view';
    case CASHIER_CASH_REGISTER_EDIT = 'cashier-cash_register-edit';
    case CASHIER_CASH_REGISTER_DELETE = 'cashier-cash_register-delete';

    case CASHIER_PAYMENT_VIEW = 'cashier-payment-view';
    case CASHIER_PAYMENT_EDIT = 'cashier-payment-edit';
    case CASHIER_PAYMENT_DELETE = 'cashier-payment-delete';

    case CASHIER_CASH_BANK_VIEW = 'cashier-cash_bank-view';
    case CASHIER_CASH_BANK_EDIT = 'cashier-cash_bank-edit';
    case CASHIER_CASH_BANK_DELETE = 'cashier-cash_bank-delete';

    case CASHIER_CHEQUE_BANK_VIEW = 'cashier-cheque_bank-view';
    case CASHIER_CHEQUE_BANK_EDIT = 'cashier-cheque_bank-edit';
    case CASHIER_CHEQUE_BANK_DELETE = 'cashier-cheque_bank-delete';

    case CASHIER_DENOMINATION_VIEW = 'cashier-denomination-view';
    case CASHIER_DENOMINATION_EDIT = 'cashier-denomination-edit';
    case CASHIER_DENOMINATION_DELETE = 'cashier-denomination-delete';
    case ADMIN_CASHIER_TOP_UP_VIEW_CASHIER_TOP_UP = 'admin-cashier_top_up-view_cashier_top_up';
    case ADMIN_CASHIER_TOP_UP_CREATE_CASHIER_TOP_UP = 'admin-cashier_top_up-create_cashier_top_up';
    case ADMIN_CASHIER_TOP_UP_EDIT_CASHIER_TOP_UP = 'admin-cashier_top_up-edit_cashier_top_up';
    case ADMIN_CASHIER_TOP_UP_DELETE_CASHIER_TOP_UP = 'admin-cashier_top_up-delete_cashier_top_up';

    // Reports
    case REPORTS_CUSTOMER_REPORT_VIEW = 'reports-customer_report-view';
    case REPORTS_TREE_REPORT_VIEW = 'reports-tree_report-view';
    case REPORTS_PAYMENT_REPORT_VIEW = 'reports-payment_report-view';
    case REPORTS_COMMISSION_REPORT_VIEW = 'reports-commision_report-view';
    case REPORT_INSTALLMENT_REPORT_VIEW = 'report-installment_report-view';
    case REPORT_FULL_PAYMENT_REPORT_VIEW = 'report-full_payment_report-view';

    // Commissions Sub-Permissions
    case COMMISSIONS_COMMISSION_VIEW = 'commissions-commission-view';
    case COMMISSIONS_COMMISSION_EDIT = 'commissions-commission-edit';
    case COMMISSIONS_COMMISSION_DELETE = 'commissions-commission-delete';

    // Policy Add Proposal
    case POLICY_ADD_PROPOSAL_VIEW = 'policy-add_proposal-view';
    case POLICY_ADD_PROPOSAL_APPROVE = 'policy-add_proposal-approve';
    case POLICY_ADD_PROPOSAL_REJECT = 'policy-add_proposal-reject';

    case POLICY_APPROVE_PROPOSAL_VIEW = 'policy-approve_proposal-view';
    case POLICY_APPROVE_PROPOSAL_APPROVE = 'policy-approve_proposal-approve';
    case POLICY_APPROVE_PROPOSAL_REJECT = 'policy-approve_proposal-reject';

    case POLICY_ISSUE_AGREEMENT_VIEW = 'policy-issue_agreement-view';
    case POLICY_ISSUE_AGREEMENT_APPROVE = 'policy-issue_agreement-approve';
    case POLICY_ISSUE_AGREEMENT_REJECT = 'policy-issue_agreement-reject';

    case POLICY_APPROVE_AGREEMENT_VIEW = 'policy-approve_agreement-view';
    case POLICY_APPROVE_AGREEMENT_APPROVE = 'policy-approve_agreement-approve';
    case POLICY_APPROVE_AGREEMENT_REJECT = 'policy-approve_agreement-reject';

    case POLICY_ISSUE_OWNERSHIP_CERTIFICATE_VIEW = 'policy-issue_ownership_certificate-view';
    case POLICY_ISSUE_OWNERSHIP_CERTIFICATE_APPROVE = 'policy-issue_ownership_certificate-approve';
    case POLICY_ISSUE_OWNERSHIP_CERTIFICATE_REJECT = 'policy-issue_ownership_certificate-reject';

    case POLICY_APPROVE_OWNERSHIP_CERTIFICATE_VIEW = 'policy-approve_ownership_certificate-view';
    case POLICY_APPROVE_OWNERSHIP_CERTIFICATE_APPROVE = 'policy-approve_ownership_certificate-approve';
    case POLICY_APPROVE_OWNERSHIP_CERTIFICATE_REJECT = 'policy-approve_ownership_certificate-reject';



    public function forRoleOrPermission(string $role = 'Super Admin'): string
    {
        return "role_or_permission:$role|{$this->value}";
    }
}
