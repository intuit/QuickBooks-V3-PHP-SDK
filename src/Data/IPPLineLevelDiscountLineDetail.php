<?php
namespace QuickBooksOnline\API\Data;

/**
 * @xmlNamespace http://schema.intuit.com/finance/v3
 * @xmlType DiscountOverride
 * @xmlName IPPLineLevelDiscountLineDetail
 * @var IPPLineLevelDiscountLineDetail
 * @xmlDefinition 
				Product: QBO
				Description: Per-item line-level discount block.
				PercentBased=true requires DiscountPercent. PercentBased=false
				requires Line.Amount. SourceLineRef is required and must reference
				an existing SalesItemLineDetail.Id in the same transaction.
			
 */
class IPPLineLevelDiscountLineDetail
	extends IPPDiscountOverride	{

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
				if (property_exists('IPPLineLevelDiscountLineDetail',$initPropName) || property_exists('QuickBooksOnline\API\Data\IPPLineLevelDiscountLineDetail',$initPropName))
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
								Description: Reference to the Line.Id of the
								SalesItemLineDetail this discount applies to. Required on
								create and update. Must remain stable through sparse update.
							
	 * @xmlType element
	 * @xmlNamespace http://schema.intuit.com/finance/v3
	 * @xmlName SourceLineRef
	 * @var com\intuit\schema\finance\v3\IPPReferenceType
	 */
	public $SourceLineRef;


} // end class IPPLineLevelDiscountLineDetail
