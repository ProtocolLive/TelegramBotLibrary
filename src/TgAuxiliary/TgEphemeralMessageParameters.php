<?php
namespace ProtocolLive\TelegramBotLibrary\TgAuxiliary;

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @link https://core.telegram.org/bots/api#ephemeralmessageparameters
 * @version 2026.11.27.00
 */
final class TgEphemeralMessageParameters{
  /**
   * Describes the parameters of an ephemeral message to be sent.
   * @param int|null $USer Identifier of the user who will receive the message; required unless the message is sent as an ephemeral reply to a callback query. If omitted, then the parameter chat_id of the method is ignored. If specified together with callback_query_id, then it must be the identifier of the user who pressed the button. Must be omitted for messages sent in chats where the bot isn't a member, unless the message is a reply to an ephemeral message. It is not guaranteed that the user will receive the message, especially if they are offline. See here for more details.
   * @param string|null $QueryId Identifier of the callback query which triggered the message, if any. If specified and receiver_user_id is omitted, then the message is sent as an ephemeral reply to the callback query and will be shown only to the user who pressed the button. Ephemeral replies can't be sent to callback queries from messages in channel direct messages chats. The bot must still answer the callback query using answerCallbackQuery.
   * @param bool $ReplaceQueryMsg If the ephemeral message must be shown in place of the original message. Must be False for callback queries from ephemeral messages, which must be edited using regular editEphemeralMessage… methods.
   */
  public function __construct(
    public int|null $USer = null,
    public string|null $QueryId = null,
    public bool $ReplaceQueryMsg = false,
  ){}

  public function ToArray():array{
    return [
      'receiver_user_id' => $this->USer,
      'callback_query_id' => $this->QueryId,
      'replace_callback_query_message' => $this->ReplaceQueryMsg,
    ];
  }
}