<?php
namespace ProtocolLive\TelegramBotLibrary\TgObjects;
use ProtocolLive\TelegramBotLibrary\TgAuxiliary\TgPhotoSize;
use ProtocolLive\TelegramBotLibrary\TgInterfaces\{
  TgEventInterface,
  TgForwadableInterface,
  TgMessageInterface
};

/**
 * This object represents a live photo.
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @link https://core.telegram.org/bots/api#livephoto
 * @version 2026.11.28.00
 */
final class TgPhotoLive
implements TgEventInterface,
TgForwadableInterface,
TgMessageInterface{
  /**
   * Available sizes of the corresponding static photo
   * @var TgPhotoSize[]|null $Photos
   */
  public array|null $Photos;
  /**
   * Identifier for the video file, which can be used to download or reuse the file
   */
  public string $Id;
  /**
   * Unique identifier for the video file, which is supposed to be the same over time and for different bots. Can't be used to download or reuse the file.
   */
  public string $IdUnique;
  /**
   * Video width as defined by the sender
   */
  public int $Width;
  /**
   * Video height as defined by the sender
   */
  public int $Height;
  /**
   * Duration of the video in seconds as defined by the sender
   */
  public int $Duration;
  /**
   * MIME type of the file as defined by the sender
   */
  public string|null $Mime;
  /**
   * File size in bytes. It can be bigger than 2^31 and some programming languages may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a signed 64-bit integer or double-precision float type is safe for storing this value.
   */
  public int|null $Size;

  public function __construct(
    array $Data
  ){
    $this->Id = $Data['file_id'];
    $this->IdUnique = $Data['file_unique_id'];
    $this->Width = $Data['width'];
    $this->Height = $Data['height'];
    $this->Duration = $Data['duration'];
    $this->Mime = $Data['mime_type'] ?? null;
    $this->Size = $Data['file_size'] ?? null;
    if(isset($Data['photo'])):
      foreach($Data['photo'] as &$photo):
        $photo = new TgPhotoSize($photo);
      endforeach;
      $this->Photos = $Data['photo'];
    else:
      $this->Photos = null;
    endif;
  }
}