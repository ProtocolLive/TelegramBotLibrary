<?php
namespace ProtocolLive\TelegramBotLibrary\TgObjects;
use ProtocolLive\TelegramBotLibrary\TgAuxiliary\{
  TgMessageData,
  TgPhotoSize
};
use ProtocolLive\TelegramBotLibrary\TgEnums\TgPaidMediaType;
use ProtocolLive\TelegramBotLibrary\TgInterfaces\{
  TgEventInterface,
  TgForwadableInterface,
  TgMessageInterface,
  TgPaidMediaInterface
};

/**
 * Describes the paid media added to a message.
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @link https://core.telegram.org/bots/api#paidmediainfo
 * @version 2026.11.28.00
 */
final readonly class TgPaidMediaInfo
implements TgEventInterface,
TgForwadableInterface,
TgMessageInterface{
  public TgMessageData $Data;
  /**
   * The number of Telegram Stars that must be paid to buy access to the media
   */
  public int $Price;
  /**
   * Information about the paid media
   * @var TgPaidMediaInterface[]
   */
  public array $Medias;

  public function __construct(
    array $Data
  ){
    $this->Data = new TgMessageData($Data);
    $this->Price = $Data['paid_media']['star_count'];

    foreach($Data['paid_media']['paid_media'] as &$media):
      if($media['type'] === TgPaidMediaType::PhotoLive->value):
        $media = new TgPhotoLive($media['live_photo']);
      elseif($media['type'] === TgPaidMediaType::Photo->value):
        foreach($media['photo'] as &$photo):
          $photo = new TgPhotoSize($photo);
        endforeach;
        $media = $media['photo'];
      elseif($media['type'] === TgPaidMediaType::Video->value):
        $media = new TgVideo($media);
      else:
        $media = new TgPaidMediaPreview($media);
      endif;
    endforeach;
    $this->Medias = $Data['paid_media']['paid_media'];
  }
}