<?php
namespace ProtocolLive\TelegramBotLibrary\TgObjects;
use ProtocolLive\TelegramBotLibrary\TgInterfaces\TgPaidMediaInterface;

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @version 2026.11.28.00
 */
final readonly class TgPaidMediaPreview
implements TgPaidMediaInterface{
  /**
   * Media width as defined by the sender
   */
  public int|null $Width;
  /**
   * Media height as defined by the sender
   */
  public int|null $Height;
  /**
   * Duration of the media in seconds as defined by the sender
   */
  public int|null $Duration;

  public function __construct(
    array $Data
  ){
    $this->Width = $Data['width'];
    $this->Height = $Data['height'];
    $this->Duration = $Data['duration'];
  }
}