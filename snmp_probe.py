import asyncio
from pysnmp.hlapi.v1arch.asyncio import *

async def run():
    dispatcher = SnmpDispatcher()
    try:
        result = await get_cmd(
            dispatcher,
            CommunityData('public'),
            await UdpTransportTarget.create(('10.0.1.67', 161)),
            ObjectType(ObjectIdentity('1.3.6.1.2.1.1.1.0')),
        )
        print(result)
    finally:
        dispatcher.close_dispatcher()

asyncio.run(run())
