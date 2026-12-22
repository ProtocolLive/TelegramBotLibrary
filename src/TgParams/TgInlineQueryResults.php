<?php
namespace ProtocolLive\TelegramBotLibrary\TgParams;
use ProtocolLive\TelegramBotLibrary\TgInterfaces\TgInlineQueryInterface;

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @version 2026.12.22.00
 */
final class TgInlineQueryResults{
  private array $Results = [];

  public function __construct(
    TgInlineQueryInterface|null $Result = null
  ){
    if($Result instanceof TgInlineQueryInterface):
      $this->Add($Result);
    endif;
  }

  public function Add(
    TgInlineQueryInterface $Result
  ):void{
    $this->Results[] = $Result->ToArray();
  }

  public function ToArray():array{
    return $this->Results;
  }
}