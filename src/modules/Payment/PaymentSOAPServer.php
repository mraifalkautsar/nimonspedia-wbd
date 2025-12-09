<?php

namespace Modules\Payment;

use Core\Database;

class PaymentSOAPServer
{
    public function syncPayment($orderId, $status, $userId, $amount, $paymentType, $transactionId, $transactionTime)
    {
        error_log("SOAP Payment Sync Received: Order=$orderId, Status=$status, User=$userId, Amount=$amount");
        
        try {
            $pdo = Database::getInstance();
            
            $stmt = $pdo->prepare("
                UPDATE topups 
                SET status = :status, 
                    payment_type = :payment_type,
                    updated_at = NOW()
                WHERE order_id = :order_id
            ");
            
            $stmt->execute([
                ':status' => $status,
                ':payment_type' => $paymentType,
                ':order_id' => $orderId
            ]);
            
            error_log("SOAP: Topup record updated successfully");
            
            return json_encode([
                'success' => true,
                'message' => 'Payment synced successfully',
                'order_id' => $orderId
            ]);
            
        } catch (\Exception $e) {
            error_log("SOAP Payment Sync Error: " . $e->getMessage());
            return json_encode([
                'success' => false,
                'message' => 'Payment sync failed: ' . $e->getMessage(),
                'order_id' => $orderId
            ]);
        }
    }
}

if (basename($_SERVER['SCRIPT_FILENAME']) === 'PaymentSOAPServer.php') {
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['wsdl'])) {
        header('Content-Type: text/xml; charset=utf-8');
        echo <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<definitions name="PaymentService"
    targetNamespace="http://nimonspedia.local/soap/payment"
    xmlns="http://schemas.xmlsoap.org/wsdl/"
    xmlns:soap="http://schemas.xmlsoap.org/wsdl/soap/"
    xmlns:tns="http://nimonspedia.local/soap/payment"
    xmlns:xsd="http://www.w3.org/2001/XMLSchema">

    <message name="syncPaymentRequest">
        <part name="orderId" type="xsd:string"/>
        <part name="status" type="xsd:string"/>
        <part name="userId" type="xsd:string"/>
        <part name="amount" type="xsd:string"/>
        <part name="paymentType" type="xsd:string"/>
        <part name="transactionId" type="xsd:string"/>
        <part name="transactionTime" type="xsd:string"/>
    </message>

    <message name="syncPaymentResponse">
        <part name="return" type="xsd:string"/>
    </message>

    <portType name="PaymentPortType">
        <operation name="syncPayment">
            <input message="tns:syncPaymentRequest"/>
            <output message="tns:syncPaymentResponse"/>
        </operation>
    </portType>

    <binding name="PaymentBinding" type="tns:PaymentPortType">
        <soap:binding style="rpc" transport="http://schemas.xmlsoap.org/soap/http"/>
        <operation name="syncPayment">
            <soap:operation soapAction="urn:PaymentService#syncPayment"/>
            <input>
                <soap:body use="encoded" namespace="urn:PaymentService" encodingStyle="http://schemas.xmlsoap.org/soap/encoding/"/>
            </input>
            <output>
                <soap:body use="encoded" namespace="urn:PaymentService" encodingStyle="http://schemas.xmlsoap.org/soap/encoding/"/>
            </output>
        </operation>
    </binding>

    <service name="PaymentService">
        <port name="PaymentPort" binding="tns:PaymentBinding">
            <soap:address location="http://nginx/soap/payment"/>
        </port>
    </service>
</definitions>
XML;
        exit;
    }

    // Handle SOAP request
    try {
        $server = new \SoapServer(null, [
            'uri' => 'urn:PaymentService',
            'encoding' => 'UTF-8'
        ]);
        $server->setClass(PaymentSOAPServer::class);
        $server->handle();
    } catch (\Exception $e) {
        error_log("SOAP Server Error: " . $e->getMessage());
        http_response_code(500);
        echo "SOAP Server Error";
    }
}