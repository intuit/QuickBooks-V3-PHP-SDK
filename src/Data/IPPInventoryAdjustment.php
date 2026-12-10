<?php
namespace QuickBooksOnline\API\Data;

/**
 * @xmlNamespace http://schema.intuit.com/finance/v3
 * @xmlType Transaction
 * @xmlName IPPInventoryAdjustment
 * @var IPPInventoryAdjustment
 * @xmlDefinition 
				Product: QBO
				Description: The Inventory Adjustment request element
			
 */
class IPPInventoryAdjustment
	extends IPPTransaction	{

		/**                                                                       
		* Initializes this object, optionally with pre-defined property values    
		*                                                                         
		* Initializes this object and it's property members, using the dictionary
		* of key/value pairs passed as an optional argument.                      
		*                                                                         
		* @param dictionary $keyValInitializers key/value pairs to be populated into object's properties 
		* @param boolean $verbose specifies whether object should echo warnings   
		*/                                                                        
		public function __construct($keyValInitializers=array(), $verbose=FALSE)
		{
			foreach($keyValInitializers as $initPropName => $initPropVal)
			{
				if (property_exists('IPPInventoryAdjustment',$initPropName) || property_exists('QuickBooksOnline\API\Data\IPPInventoryAdjustment',$initPropName))
				{
					$this->{$initPropName} = $initPropVal;
				}
				else
				{
					if ($verbose)
						echo "Property does not exist ($initPropName) in class (".get_class($this).")";
				}
			}
		}

	
	/**
	 * @Definition 
								Product: QBO
								Description: The date on the source document
								(invoice, bill, check). Populated only for companies
								with the "Allow mismatch between posting date and
								document date" option enabled; absent otherwise.
								When populated, always equals TxnDate. Exposed
								alongside PostingDate so API clients can distinguish
								"legacy company, feature never enabled" (both absent)
								from "feature enabled, transaction deliberately
								unposted" (DocumentDate populated, PostingDate absent).
								AR/AP aging, due dates, terms, printing, bank
								reconciliation, FX rate lookup and sales-tax period
								continue to read TxnDate — the semantics of
								DocumentDate and TxnDate are identical when
								DocumentDate is populated.
							
	 * @xmlType element
	 * @xmlNamespace http://schema.intuit.com/finance/v3
	 * @xmlMinOccurs 0
	 * @xmlName DocumentDate
	 * @var string
	 */
	public $DocumentDate;
	/**
	 * @Definition 
								Product: QBO
								Description: The date this transaction posts to
								the general ledger and determines its GL posting
								period, distinct from TxnDate, the document date.
								Only exposed for QBO Advanced and IES companies
								with the "Allow mismatch between posting date and
								document date" option enabled; otherwise this field
								is hidden and PostingDate always matches TxnDate.
								By default, PostingDate equals TxnDate; if TxnDate
								falls in a closed period, PostingDate automatically
								rolls forward to the first day of the next open period.
								Once a transaction's PostingDate falls in a closed
								period, no GL-impacting edit is permitted without
								explicitly reopening that period.
							
	 * @xmlType element
	 * @xmlNamespace http://schema.intuit.com/finance/v3
	 * @xmlMinOccurs 0
	 * @xmlName PostingDate
	 * @var string
	 */
	public $PostingDate;
	/**
	 * @Definition 
								Product: QBO
								Description: When this property is set to true, the "Inventory Adjustment" is treated 
								as a notice-of-shipment or packing slip. This will cause the accounting engine to book 
								the revenue from the sale of the items. When this property is set, the SalesPrice property 
								must be provided. In order for correct accounting to occur SalesPrice (per item) amount 
								must match the sales amount on the sales transaction - but no validation of this occurs 
								within the accounting engine.
							
	 * @xmlType element
	 * @xmlNamespace http://schema.intuit.com/finance/v3
	 * @xmlMinOccurs 0
	 * @xmlName ShippingAdjustment
	 * @var boolean
	 */
	public $ShippingAdjustment;
	/**
	 * @Definition 
								Product: QBO
								Description: Reference to the
								Inventory Adjustment account used to adjust inventory.
								This is an expense or opening balance equity account.
								The inventory asset account is used from item's definition.
							
	 * @xmlType element
	 * @xmlNamespace http://schema.intuit.com/finance/v3
	 * @xmlMinOccurs 1
	 * @xmlMaxOccurs 1
	 * @xmlName AdjustAccountRef
	 * @var com\intuit\schema\finance\v3\IPPReferenceType
	 */
	public $AdjustAccountRef;
	/**
	 * @Definition 
							   Product: QBO
							   Description: Customer Reference
					       
	 * @xmlType element
	 * @xmlNamespace http://schema.intuit.com/finance/v3
	 * @xmlMinOccurs 0
	 * @xmlMaxOccurs 1
	 * @xmlName CustomerRef
	 * @var com\intuit\schema\finance\v3\IPPReferenceType
	 */
	public $CustomerRef;


} // end class IPPInventoryAdjustment
