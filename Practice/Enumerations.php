<?php
// Enum declaration with backed values and methods
enum InvoiceStatus: int
{
    case Sent = 0;
    case Paid = 1;
    case Cancelled = 2;

    // Return enum name as string
    public function text(): string
    {
        return match ($this) {
            self::Sent      => 'Sent',
            self::Paid      => 'Paid',
            self::Cancelled => 'Cancelled',
        };
    }
}

// Function to print only the enum name
function printInvoiceStatus(InvoiceStatus $status): void
{
    print($status->name . PHP_EOL);
}

// Function to print enum name and value
function getInvoiceStatus(InvoiceStatus $status): void
{
    print($status->text() . $status->value . PHP_EOL);
}

// Example usage
printInvoiceStatus(InvoiceStatus::Sent);     // Sent
getInvoiceStatus(InvoiceStatus::Paid);       // Paid1
?>